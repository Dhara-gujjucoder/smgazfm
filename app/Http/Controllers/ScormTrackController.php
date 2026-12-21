<?php

namespace App\Http\Controllers;

use Exception;
use DateInterval;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\User;
use App\Models\Group;
use App\Models\Course;
use App\Models\GroupUser;
use App\Models\QuizAttempt;
use Illuminate\Support\Str;
use App\Models\GroupManager;
use App\Models\LearningPath;
use App\Models\ScormSession;
use Illuminate\Http\Request;
use App\Models\CourseComplete;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CourseEnrollment;
use Yajra\DataTables\DataTables;
use App\Models\QuizAttemptAnswer;
use App\Traits\LearningPathTrait;
use App\Models\LearnerCertificate;
use App\Models\LearningPathCourse;
use Illuminate\Support\Facades\DB;
use App\Models\CertificateSettings;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\LearningPathComplete;
use Illuminate\Support\Facades\Auth;
use App\Models\LearningPathEnrollment;
use Illuminate\Support\Facades\Config;
use App\Services\GroupDataTableService;
use App\Services\CourseDataTableService;
use App\Services\LearnerDataTableService;
use App\Services\LearningPathTableService;


class ScormTrackController extends Controller
{
    use LearningPathTrait;
    public $scormData = [
        'quiz_attempt_id' => '',
        'question_id' => '',
        'question_text' => null,
        'question_type' => null,
        'correct_answer' => [],
        'user_answer' => [],
        'is_correct' => 0,
    ];

    /**
     * Convert ISO 8601 Duration (e.g., 'PT30M') to Seconds.
     */
    private function convertIsoToSeconds($isoDuration)
    {
        try {
            // Remove fractional seconds (e.g., `0.1S` → `0S`)
            $isoDuration = preg_replace('/\.\d+S/', 'S', $isoDuration);

            $interval = new DateInterval($isoDuration);
            return ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
        } catch (Exception $e) {
            return 0; // Return 0 in case of an invalid format
        }
    }

    /**
     * Track SCORM session data such as session time and last visited location.
     * This function updates or creates a SCORM session entry for the user.
     * It records session time and tracks visited lessons to resume later.
     *
     * @param Request $request
     * @return void
     */
    public function trackScorm(Request $request)
    {
        if (Auth::check()) {
            $course_enrollment = CourseEnrollment::where('course_id', $request->course_id)->where('user_id', Auth::user()->id)->first();

            if ($course_enrollment) {

                $course_id = $request->course_id;
                $key = $request->key;
                $value = $request->value;
                $course = Course::findOrFail($course_id);

                // dd($request->all());
                if ($key == 'cmi.session_time') {
                    $sessionTimeInSeconds = $this->convertIsoToSeconds($value);
                    $scormSession = ScormSession::updateOrCreate(
                        [

                            'user_id' => auth()->id(),
                            'course_id' => $course_id,
                            'course_name' => $course->title,
                            'session_key' => $request->uniquekey,
                        ],
                        [
                            'session_time_iso' => $value,
                            'session_time' => $sessionTimeInSeconds,
                            'updated_at' => now(),
                            // 'completion' => $course_enrollment->status ?? 0,
                            'course_enrollment_id' => $course_enrollment->id ?? null, // Store course enrollment ID if exists
                        ]
                    );
                    //  Set completion ONLY on creation
                    if ($scormSession->wasRecentlyCreated) {
                        $scormSession->completion = $course_enrollment->status ?? 0;
                        $scormSession->save();
                    }
                } elseif ($key == 'cmi.suspend_data') {
                    // dd($request->all());
                    $scormSession = ScormSession::updateOrCreate(
                        [

                            'user_id' => auth()->id(),
                            'course_id' => $course_id,
                            'course_name' => $course->title,
                            'session_key' => $request->uniquekey,
                        ],
                        [
                            'updated_at' => now(),
                            'suspend_data' => $value,
                            // 'completion' => $course_enrollment->status ?? 0,
                            'course_enrollment_id' => $course_enrollment->id ?? null,
                        ]
                    );
                    //  Set completion ONLY on creation
                    if ($scormSession->wasRecentlyCreated) {
                        $scormSession->completion = $course_enrollment->status ?? 0;
                        $scormSession->save();
                    }
                    if ($request->progress) {
                        $course_enrollment->progress = $request->progress ?? 0;
                        $course_enrollment->save();
                    }
                    if (isset($request->score) || isset($request->possibleScore)) {
                        $scorm_session = ScormSession::where('session_key', $request->uniquekey)->first();
                        if (!$scorm_session) {
                            return;
                        }
                        // Ensure a quiz attempt exists
                        // 1) Fetch or create the quiz attempt

                        $attemptCount = $request->attemptCount ? ($request->attemptCount + 1) : 1;
                        Log::alert('Attempt Count: ' . $attemptCount);

                        $quizAttempt = QuizAttempt::where([
                            'user_id'          => auth()->id(),
                            'course_id'        => $course_id,
                            'scorm_session_id' => $scorm_session->id,
                            'attempt_count'    => $attemptCount,
                        ])->first();

                        if ($quizAttempt) {
                            Log::info('Updating existing quiz attempt');
                            if ($request->score > 0) {
                                $quizAttempt->update([
                                    'quiz_score'      => $request->score,
                                    'passing_score'   => $request->possibleScore,
                                    'updated_at'      => now(),
                                ]);
                            }
                        } else {
                            Log::info('Creating new quiz attempt');
                            $quizAttempt = QuizAttempt::create([
                                'user_id'          => auth()->id(),
                                'course_id'        => $course_id,
                                'scorm_session_id' => $scorm_session->id,
                                'attempt_count'    => $attemptCount,
                                'attempt_date'     => now(),
                                'quiz_score'       => $request->score,
                                'passing_score'    => $request->possibleScore,
                            ]);
                        }

                        Log::info('last score ' . $request->score . 'Config best attempt final: ' . Config::get('custom.best_attempt_final'));
                        if (Config::get('custom.best_attempt_final') == 1) {

                            /******************* */
                            // 3) Handle BEST attempt logic
                            $previousBest = $course_enrollment->quiz_score ?? 0;
                            $newScore = $request->score ?? 0;

                            if ($newScore > $previousBest) {
                                Log::info('Running best attempt final logic');

                                // Reset final attempt for all previous records
                                $all_attempt = QuizAttempt::where('user_id', $course_enrollment->user_id)
                                    ->where('course_id', $course_enrollment->course_id)
                                    ->get();

                                $all_attempt->each(function ($attempt) {
                                    $attempt->is_final_attempt = 0;
                                    $attempt->save();
                                });

                                $quizAttempt = QuizAttempt::where([
                                    'user_id'          => auth()->id(),
                                    'course_id'        => $course_id,
                                    'scorm_session_id' => $scorm_session->id,
                                    'attempt_count'    => $attemptCount,
                                ])->first();

                                // Mark this attempt as final/best
                                $quizAttempt->is_final_attempt = 1;
                                $quizAttempt->save();
                                Log::info($quizAttempt);

                                // Update best score
                                $course_enrollment->quiz_score = $request->score;
                                $course_enrollment->save();

                                $scorm_session->score = $request->score;
                                $scorm_session->save();
                            }
                            /******************* */
                        }
                    }
                } elseif ($key == 'cmi.location') {

                    $session = ScormSession::where([
                        'user_id' => auth()->id(),
                        'course_id' => $course_id,
                        'session_key' => $request->uniquekey,
                    ])->first();

                    // Get existing visited locations or initialize an empty array
                    $visitedLesson = $session ? json_decode($session->visited_lesson, true) ?? [] : [];

                    // Ensure the new location is stored only if it hasn't been visited before
                    if (!in_array($value, $visitedLesson)) {
                        $visitedLesson[] = $value;
                    }

                    $scormSession = ScormSession::updateOrCreate(
                        [

                            'user_id' => auth()->id(),
                            'course_id' => $course_id,
                            'session_key' => $request->uniquekey,
                            'course_name' => $course->title,
                        ],
                        [
                            'last_location' => $value,
                            'visited_lesson' => json_encode($visitedLesson), // Store as JSON
                            'visited_lesson_count' => count($visitedLesson), // Store as JSON
                            'updated_at' => now(),
                            // 'completion' => $course_enrollment->status ?? 0,
                            'course_enrollment_id' => $course_enrollment->id ?? null,
                        ]
                    );

                    // Set completion ONLY on creation
                    if ($scormSession->wasRecentlyCreated) {
                        $scormSession->completion = $course_enrollment->status ?? 0;
                        $scormSession->save();
                    }
                } elseif ($key == 'cmi.all_data') {
                    // Fetch the SCORM session
                    $scorm_session = ScormSession::where('session_key', $request->uniquekey)->first();
                    if (!$scorm_session) {
                        return;
                    }
                    $attemptCount = $request->attemptCount ? ($request->attemptCount + 1) : 1;

                    // Ensure a quiz attempt exists
                    $quizAttempt = QuizAttempt::updateOrCreate(
                        [
                            'user_id' => auth()->id(),
                            'course_id' => $course_id, // Fetch dynamically
                            'scorm_session_id' => $scorm_session->id,
                            'attempt_count' => $attemptCount,
                        ],
                        [
                            'attempt_date' => now(),
                            'updated_at' => now(),

                        ]
                    );

                    // Mapping of SCORM keys to database fields
                    $quiz_prefix = 'cmi.interactions.0.';
                    $updateData = [];

                    if (isset($request->scormData[$quiz_prefix . 'id'])) {
                        $updateData['question_id'] = str_replace('urn:scormdriver:', '', $request->scormData[$quiz_prefix . 'id']);
                    }

                    // Get the latest quiz attempt answer
                    $latestAttempt = QuizAttemptAnswer::where('quiz_attempt_id', $quizAttempt->id)
                        ->where('question_id', $updateData['question_id'])
                        ->orderBy('id', 'desc')
                        ->first();

                    // If no attempt exists, create a new one
                    if (!$latestAttempt) {
                        $latestAttempt = QuizAttemptAnswer::create([
                            'quiz_attempt_id' => $quizAttempt->id,
                            'question_text' => null,
                            'question_type' => null,
                            'correct_answer' => json_encode([]),
                            'user_answer' => json_encode([]),
                            'is_correct' => 0,
                        ]);
                    }



                    if (isset($request->scormData[$quiz_prefix . 'description'])) {
                        $updateData['question_text'] = $request->scormData[$quiz_prefix . 'description'];
                    }
                    if (isset($request->scormData[$quiz_prefix . 'type'])) {
                        $updateData['question_type'] = $request->scormData[$quiz_prefix . 'type'];
                    }
                    if (isset($request->scormData[$quiz_prefix . 'learner_response'])) {
                        $updateData['user_answer'] = json_encode($this->extractAnswers($request->scormData[$quiz_prefix . 'learner_response'], 'learner_response'));
                    }
                    if (isset($request->scormData[$quiz_prefix . 'correct_responses.0.pattern'])) {
                        $updateData['correct_answer'] = json_encode($this->extractAnswers($request->scormData[$quiz_prefix . 'correct_responses.0.pattern'], 'correct_responses.0.pattern'));
                    }
                    if (isset($request->scormData[$quiz_prefix . 'result']) && $request->scormData[$quiz_prefix . 'result'] === 'correct') {
                        $updateData['is_correct'] = 1;
                    }
                    // Update the attempt only once
                    if (!empty($updateData)) {
                        $latestAttempt->update($updateData);
                    }
                } elseif ($key == 'cmi.score.raw') {
                }


                $course = CourseEnrollment::where('user_id', auth()->id())->where('course_id', $course_id)->first();
                if ($course && $course->status == 1) {
                    $course->status = 2;
                    $course->save();
                }
                return response()->json(['status' => 'success'], 200);
            }
        }
    }


    /**
     * Generate a PDF certificate for the learner.
     *
     * @param int $learner_certificate_id
     * @return array
     */
    public function generatePDF($learner_certificate_id, $type = 'course')
    {

        $certificate = LearnerCertificate::findOrFail($learner_certificate_id);
        $course_enrollment = CourseEnrollment::where('user_id', $certificate->user_id)
            ->where('course_id', $certificate->course_id)
            ->first();
        $learning_path_enrollment = LearningPathEnrollment::where('user_id', $certificate->user_id)
            ->where('learning_path_id', $certificate->learning_path_id)
            ->first();

        if ($type == 'course') {
            $course = Course::findOrFail($certificate->course_id);
            $certificateSettings = CertificateSettings::where('id', $course->certificate_id)->first();
        } elseif ($type == 'learning_path') {
            $learning_path = LearningPath::findOrFail($certificate->learning_path_id);
            $certificateSettings = CertificateSettings::where('id', $learning_path->certificate_id)->first();
        } else {
            $certificateSettings = CertificateSettings::default()->first();
        }




        // Log::info('learning_path_enrollment in pdf');
        // Generate a unique filename

        // return view('certificate.certificate', [
        //     'certificateSettings' => CertificateSettings::default()->first(),
        //     'course' => Course::find(1),
        //     'user' => User::find(1),
        //       'enrollment' => $enrollment
        // ]);
        $html = view('certificate.certificate', [
            'certificateSettings' => $certificateSettings,
            'course_enrollment' => $course_enrollment,
            'learning_path_enrollment' => $learning_path_enrollment,
            'certificate' => $certificate, // Pass the certificate model to the view
            'type' => $type, // Pass the type to the view
        ])->render(); // Already rendered HTML content

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadHtml($html)
            ->setPaper('a4', 'landscape');

        $random_string = bin2hex(random_bytes(10));
        $filename = "{$random_string}.pdf";
        $path = storage_path("app/public/certificates/{$filename}");

        // Log::info($path . ' in pdf');

        if (!file_exists(storage_path('app/public/certificates'))) {
            mkdir(storage_path('app/public/certificates'), 0777, true); // create with full permissions, recursively
        }
        // Force remove the file first
        if (file_exists($path)) {
            @unlink($path); // The @ suppresses any error if file is locked
        }

        $pdf->save($path);
        Log::info('save in pdf');
        return [
            'file_url' => asset("storage/certificates/{$filename}"),
            'file_path' => $path,
            'filename' => $filename,
        ];
    }

    public function generatePDFold($learner_certificate_id)
    {

        $certificate = LearnerCertificate::findOrFail($learner_certificate_id);
        $certificateSettings = CertificateSettings::default()->first();
        $course = Course::findOrFail($certificate->course_id);
        $user = User::findOrFail($certificate->user_id);
        $enrollment = CourseEnrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
        // Generate a unique filename

        return view('certificate.certificate', [
            'certificateSettings' => CertificateSettings::default()->first(),
            'course' => Course::find(1),
            'user' => User::find(1),
            'enrollment' => $enrollment
        ]);

        $html = view('certificate.certificate', [
            'certificateSettings' => $certificateSettings,
            'course' => $course,
            'user' => $user,
            'enrollment' => $enrollment
        ])->render(); // Already rendered HTML content

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Register the font manually (fallback to Arial if Inter fails)
        $fontDir = resource_path('fonts');

        $dompdf->getOptions()->setChroot(public_path()); // optional
        $fontMetrics = $dompdf->getFontMetrics();
        $fontMetrics->registerFont(
            [
                'family' => 'Inter',
                'weight' => 'normal',
                'style'  => 'normal',
            ],
            $fontDir . '/Inter-Regular.ttf'
        );

        // Must use 'inter' here to match

        $dompdf->loadHtml($html);
        // $dompdf->loadHtml($html)->setPaper('a4', 'landscape');
        // $dompdf->setOption(['isRemoteEnabled' => true]); // Optional in latest versions
        $filename = "certificate_{$certificate->id}.pdf";
        $path = storage_path("app/public/certificates/{$filename}");


        if (!file_exists(storage_path('app/public/certificates'))) {
            mkdir(storage_path('app/public/certificates'), 0777, true); // create with full permissions, recursively
        }
        // Force remove the file first
        if (file_exists($path)) {
            @unlink($path); // The @ suppresses any error if file is locked
        }

        $dompdf->setPaper('a4', 'landscape');
        $dompdf->render();
        $output = $dompdf->output();

        file_put_contents(storage_path('app/public/certificates/certificate.pdf'), $output);

        return [
            'file_url' => asset("storage/certificates/{$filename}"),
            'file_path' => $path,
            'filename' => $filename,
        ];
    }

    /**
     * Extract answers from the log data based on a specific pattern key.
     * This function cleans up the answers by removing the 'urn:scormdriver:' prefix.
     *
     * @param string $logData
     * @param string $patternKey
     * @return array
     */
    public function extractAnswers($logData, $patternKey)
    {
        $cleanAnswers = array_map(fn($answer) => str_replace('urn:scormdriver:', '', $answer), explode('[,]', $logData));
        return $cleanAnswers;
    }

    /* Retrieve SCORM session data for DataTables.
     * Includes user details, course, lesson, session time, and completion status.
     * Allows filtering by completion status.*/
    public function index(Request $request, $tab = 'activity')
    {

        $data['page_title'] = 'Analysis';
        $data['groups'] = Group::active()->when(auth()->user()->hasRole('manager'), function ($query) {
            $query->whereIn('id', Auth::user()->group_managers->pluck('id'));
        })->get();
        $category_ids = $data['groups']->pluck('categories')->flatten()->pluck('id')->unique()->toArray();
        $data['courses'] =  Course::active()->when(auth()->user()->hasRole('manager'), function ($q) use ($category_ids) {
            $q->whereHas('categories', function ($q) use ($category_ids) {
                $q->whereIn('category_id', $category_ids);
            });
        })->get();
        $data['learners'] =  User::where(function ($query) {
            $query
                // Users who HAVE learner role → learner_type must be 1
                ->whereHas('roles', function ($q) {
                    $q->where('name', 'learner');
                }, '=', 1)
                ->whereIn('learner_type', [0, 1, 3])

                // OR users who do NOT have learner role → no learner_type condition
                ->orWhereDoesntHave('roles', function ($q) {
                    $q->where('name', 'learner');
                });
        })
            ->when(auth()->user()->hasRole('manager'), function ($q) {
                $q->where(function ($sub) {
                    $sub->whereHas('groups', function ($g) {
                        $g->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
                    })->orWhere('learner_type', 0);
                });
            })->get();
        $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))->pluck('user_id')->toArray();
        $contractors = User::externalContractors()->pluck('id')->toArray();
        $allowedLearnerIds = array_merge($allowedLearnerIds, $contractors);
        if ($request->ajax()) {
            if ($tab == 'activity') {

                $query = ScormSession::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
                    $q->whereIn('user_id', $allowedLearnerIds);
                })
                    ->when($request->date_range && $request->date_range != 'all', function ($query) use ($request) {
                        $query->where('scorm_sessions.updated_at', '>=', now()->subDays($request->date_range));
                    })

                    ->when($request->learner_ids, function ($query) use ($request) {
                        $query->whereIn('user_id', $request->learner_ids);
                    })
                    ->when($request->course_ids, function ($query) use ($request) {
                        $query->whereIn('course_id', $request->course_ids);
                    })
                    ->when($request->group_ids, function ($query) use ($request) {
                        // Filter by group
                        $userIds = DB::table('group_users')
                            ->whereIn('group_id', $request->group_ids)
                            ->pluck('user_id');
                        $query->whereIn('user_id', $userIds);
                    });

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('user.name', function ($query) {
                        return "<div class='brand-div'>
                                    <div class='brand-icon'><img src=" . getProfileImage($query->user?->profile_path, $query->user?->name) . " alt=''></div>
                                    <div class='brand-info table-hed-title'>
                                        <h6><a href=" . route('learners.show', $query->user?->id) . "  class='text-link-unline'>" . htmlspecialchars($query->user?->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                                    </div>" .
                            ($query->user?->status == 0 ? "<div class='table-sm-btn round-border-btn darkgraybg'>Inactive</div>" : "") .
                            ($query->user?->trashed() ? "<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "") .
                            "</div>";
                    })
                    ->addColumn('learner_type', function ($query) {
                        return $query->user?->learner_type_text ?? '';
                    })
                    ->addColumn('company', function ($query) {
                        return $query->user?->company ?? '';
                    })
                    ->addColumn('course.title', function ($query) {
                        return "<a class='text-link-unline' href=\"" . route('course.show', $query->course_id) . "\">" . $query->course_name .  "</a>" . ($query->course->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "");
                        // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
                    })
                    ->addColumn('lesson', function ($query) {
                        return $query->course->lesson ?? '';
                    })

                    ->orderColumn('user.name', function ($query, $direction) {
                        $query->select('scorm_sessions.*') // Ensure scorm_sessions.id remains correct
                            ->join('users', 'scorm_sessions.user_id', '=', 'users.id')
                            ->orderBy('users.name', $direction);
                    })
                    ->editColumn('completion', function ($query) {
                        $status = '<div class="table-status-cell">' . $query->statusBadge();

                        if ($query->completion == 3 && $query->course_enrollment && $query->course_enrollment->status == 3  && $query->course_enrollment->learner_certificate && $query->course->certificate_status == 1) {
                            $encryptedId = encrypt($query->course_enrollment->learner_certificate->id);
                            $status .= '<a class="text-link-unline" href="' . route('certi.download', ['id' => $encryptedId]) . '" download>Certificate<i class="ti ti-download"></i></a>';
                            if (auth()->user()->hasRole('super_admin')) {
                                $status .= '<a data-id="' . $encryptedId . '" class="btn btn-outline-warning btn-sm table-sm-btn bluebg sendcertificate" 
                               data-bs-toggle="tooltip" data-html="true" data-bs-placement="top" title="Regenerate the certificate and resend it to the learner">Regenerate</a>';
                            }
                        }

                        return $status .= '</div>';
                    })
                    ->editColumn('completion_2', function ($query) {
                        return $query->status_display;
                    })
                    ->addColumn('completion_status', function ($query) {
                        return $query->status_display;
                    })
                    ->addColumn('quiz', function ($query) {
                        return $query->quiz ?? '';
                    })
                    ->orderColumn('quiz', function ($query, $direction) {
                        $query->orderBy('score', $direction);
                    })


                    ->addColumn('date', function ($query) {
                        return $query->created_at->format('d M Y h:i A');
                    })
                    ->editColumn('session_time', function ($query) {
                        return convertSecondsToHuman($query->session_time);
                    })
                    ->filterColumn('completion_status', function ($query, $keyword) {
                        if (strtolower($keyword) == 'completed') {
                            $query->where("completion", 3);
                        } elseif (strtolower($keyword) == 'inprogress') {
                            $query->where("completion", 2);
                        }
                    })

                    ->rawColumns(['completion', 'user.name', 'quiz', 'course.title', 'lesson'])
                    ->make(true);
            } elseif ($tab == 'learners') {
                $dataTableService = app(\App\Services\LearnerDataTableService::class);
                $from_report = 1;
                return $dataTableService->get($request, 1, $from_report);
            } elseif ($tab == 'groups') {
                $dataTableService = app(GroupDataTableService::class);
                return $dataTableService->get($request);
            } elseif ($tab == 'courses') {
                $dataTableService = app(CourseDataTableService::class);
                return $dataTableService->get($request, 1);
            } elseif ($tab == 'learning-paths') {
                $dataTableService = app(LearningPathTableService::class);
                return $dataTableService->get($request);
            }
        }
        $data['courses_count'] = Course::when(auth()->user()->hasRole('manager'), function ($q) use ($category_ids) {
            $q->whereHas('categories', function ($q) use ($category_ids) {
                $q->whereIn('category_id', $category_ids);
            });
        })->where('publish', 1)->count();
        // $data['learner_count'] = User::role('learner')->where(function ($query) {
        //     $query->whereHas('courses') // Assuming this is your course enrollment relation
        //         ->orWhereHas('learning_paths'); // And this is your learning path relation
        // })->distinct('id')->count();
        $data['learner_count'] = User::withLearnerRoleOrHistory()->where('email_verified_at', '!=', null)
            ->when(auth()->user()->hasRole('manager'), function ($q) {
                $q->where(function ($sub) {
                    $sub->whereHas('groups', function ($g) {
                        $g->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
                    })->orWhere('learner_type', 0);
                });
            }) // Ensures the user is enrolled in at least one course
            ->count();
        // ->count();
        // dd(  $data['learner_count'] );
        $data['completed_courses_count'] = CourseComplete::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })->count();
        // $data['hours_spent'] = convertSecondsToHour(ScormSession::sum('session_time'));
        $data['group_count'] = Group::active()->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereIn('id', Auth::user()->group_managers->pluck('id'));
        })->count();
        $data['tab'] = $tab;
        return view('scorm.report', $data);
    }

    /**
     * Mark the course as completed for the authenticated user.
     *
     * This function performs the following actions:
     * 1. Retrieves the user's course enrollment and SCORM session data.
     * 2. Marks the session and course as completed.
     * 3. If certificates are enabled for the course, generates and stores a PDF certificate.
     * 4. Creates a course completion record with relevant metadata.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $courseId
     * @return bool
     */
    public function completeCourse(Request $request)
    {
        Log::info('in complete course');

        try {

            DB::beginTransaction();
            $user = Auth::user();

            // get enrollment details for generate certificate and status change
            $enrolled = CourseEnrollment::where('course_id', $request->course_id)
                ->where('user_id', $user->id)
                ->first();

            //get session details for generate certificate and status change
            $session = ScormSession::where([
                'user_id' => auth()->id(),
                'course_id' => $request->course_id,
                'session_key' => $request->uniquekey,
            ])->first();

            // if ($session->completion == 1) {
            //     Log::info('Session already completed');
            //     return true; // Session already completed, no further action needed
            // }
            $course = Course::findOrFail($request->course_id);
            $certificate = CertificateSettings::default()->first();

            //get certificate settings
            $certificateSettings = CertificateSettings::where('id', $course->certificate_id)->first();
            if ($certificateSettings) {
                $certificate = $certificateSettings;
            }

            //mark session as completed
            $session->completion = 3;
            $session->save();

            //mark course as completed and store final score of quiz
            if ($enrolled->status != 3) {

                $last_quiz_attempt = QuizAttempt::where('user_id', $user->id)
                    ->where('course_id', $request->course_id)->where('scorm_session_id', $session->id)
                    ->orderBy('id', 'desc')->first();

                if ($last_quiz_attempt) {
                    $last_quiz_attempt->is_final_attempt = 1;
                    $last_quiz_attempt->save();
                }
                $enrolled->quiz_score = $last_quiz_attempt->quiz_score ?? 0;
                $enrolled->passing_score = $last_quiz_attempt->passing_score ?? 0;
                $enrolled->save();
            }

            $enrolled->status = 3;
            $enrolled->save();



            $raw = optional($enrolled->first_scorm_session)?->getRawOriginal('created_at');



            // Create or update the course completion record
            $course_complete = CourseComplete::firstOrCreate(
                [
                    'user_id' => (int)$user->id,
                    'course_id' => (int)$request->course_id,
                ],
                [
                    'session_id' => $session->id,
                    'certificate_id' => null,
                    'start_date' => $raw ? substr($raw, 0, 10) : date('Y-m-d'),
                    // 'start_date' => optional($enrolled->first_scorm_session)->created_at?->toDateString() ?? now()->toDateString(),
                    'end_date' => date('Y-m-d'),
                ]
            );

            // if the course has a certificate enabled, create or update the learner certificate
            // if ($course->certificate_status == 1) {
            $learner_certificate = LearnerCertificate::firstOrCreate(
                [
                    'user_id' => (int)$user->id,
                    'course_id' => (int)$request->course_id,
                ],
                [
                    'certificate_settings_id' => $certificate->id,
                    'date' => date('Y-m-d'),
                    'expiry_date' => $course->computed_expiry_date ?? null,
                ]
            );
            // Only generate PDF if it was newly created
            if ($learner_certificate->wasRecentlyCreated) {
                $certificate_response = $this->generatePDF($learner_certificate->id);
                $learner_certificate->certificate_path = $certificate_response['file_url'];
                $learner_certificate->save();
            }
            // }

            // Create or update the course completion record
            $course_complete->certificate_id = $learner_certificate->id;
            $course_complete->save();

            $groupIds = auth()->user()->groups->pluck('id')->toArray();
            if ($groupIds) {
                $manager_ids = GroupManager::whereIn('group_id', $groupIds)->pluck('user_id')->toArray();
            } else {
                $manager_ids = [];
            }
            if ($enrolled->learning_path_id == null && $course_complete->wasRecentlyCreated) {
                sendMultiRoleNotification(
                    [1, 2],
                    9,
                    [
                        'username' => auth()->user()->name,
                        'coursename' => $course->title
                    ],
                    'learners.index',
                    [],
                    [],
                    $manager_ids
                );

                sendCourseCompletionEmail(
                    $user->id,
                    $course->id,
                    $learner_certificate->id,
                );
            }

            $learningPath_ids = LearningPathCourse::where('course_id', $course->id)
                ->whereHas('course', fn($q) => $q->whereNull('deleted_at'))
                ->pluck('learning_path_id')
                ->unique();

            $learningPaths = LearningPath::whereIn('id', $learningPath_ids)->get();
            //create a certificate if the course is from learning path and completed entire learning path
            if ($learningPaths) {

                if ($learningPaths->isNotEmpty()) {
                    foreach ($learningPaths as $learningPath) {
                        if ($learningPath->user_learning_path_enrollment) {
                            // Check if the user has completed all courses in the learning pathif
                            $completedCourses = CourseComplete::where('user_id', $user->id)
                                ->whereIn('course_id', $learningPath->learning_path_courses()
                                    ->whereHas('course', function ($query) {
                                        $query->whereNull('deleted_at');
                                    })->pluck('course_id'))
                                ->count();

                            $learning_path_courses_count = $learningPath->learning_path_courses()
                                ->whereHas('course', function ($query) {
                                    $query->whereNull('deleted_at');
                                })->count();

                            Log::info('id:' . $learningPath->id . '__completedCourses:: ' . $completedCourses . 'learning_path_courses_count:: ' . $learning_path_courses_count);

                            $this->updateStatusBasedOnCourses($learningPath->id, $user->id);
                            if ($completedCourses >= $learning_path_courses_count &&  $learning_path_courses_count > 0) {

                                // Get the first session created_at across all courses in the learning path
                                $firstSession = $learningPath->courses
                                ->flatMap(fn($course) => $course->scorm_sessions)
                                ->sortBy(fn($s) => $s->getRawOriginal('created_at'))
                                ->first();

                                $firstScormSessionDate = $firstSession
                                ? substr($firstSession->getRawOriginal('created_at'), 0, 10)
                                : date('Y-m-d');

                                $learning_path_complete = LearningPathComplete::firstOrCreate(
                                    [
                                        'user_id' => auth()->id(),
                                        'learning_path_id' => $learningPath->id,
                                    ],
                                    [
                                        'certificate_id' => null,
                                        'start_date'      => $firstScormSessionDate,
                                        'end_date'        => date('Y-m-d'),
                                    ]
                                );

                                // Generate a certificate for the learning path
                                $learner_certificate = LearnerCertificate::firstOrCreate(
                                    [
                                        'user_id' => auth()->id(),
                                        'learning_path_id' => $learningPath->id,
                                    ],
                                    [
                                        'certificate_settings_id' => $certificate->id,
                                        'date' => date('Y-m-d'),
                                    ]
                                );



                                // Only generate PDF if it was newly created
                                if ($learner_certificate->wasRecentlyCreated) {
                                    $certificate_response = $this->generatePDF($learner_certificate->id, 'learning_path');
                                    $learner_certificate->certificate_path = $certificate_response['file_url'];
                                    $learner_certificate->save();
                                }

                                // Create or update the course completion record
                                $learning_path_complete->certificate_id = $learner_certificate->id;
                                $learning_path_complete->save();

                                Log::info('in learning path complete:: ' . $learningPath->id);
                                //Notification
                                $groupIds = auth()->user()->groups->pluck('id')->toArray();
                                if ($groupIds) {
                                    $manager_ids = GroupManager::whereIn('group_id', $groupIds)->pluck('user_id')->toArray();
                                } else {
                                    $manager_ids = [];
                                }
                                $learning_path = LearningPath::where('id', $learningPath->id)->first();
                                if ($learning_path_complete->wasRecentlyCreated) {
                                    sendMultiRoleNotification(
                                        [1, 2],
                                        10,
                                        [
                                            'username' => auth()->user()->name,
                                            'learning_path_name' => $learning_path->title
                                        ],
                                        'learners.index',
                                        [],
                                        [],
                                        $manager_ids
                                    );
                                    sendLearningPathCompletionEmail(
                                        $user->id,
                                        $learningPath->id,
                                        $learner_certificate->id,
                                    );
                                }
                            }
                        }
                    }
                }
            }

            DB::commit();
            return true;
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            Log::error($th);
            return false;
        }
    }
}
