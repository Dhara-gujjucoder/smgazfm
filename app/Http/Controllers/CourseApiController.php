<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use Exception;
use DateInterval;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Jobs\GeneralCronJob;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CertificateSettings;
use App\Models\LearningPathEnrollment;
use App\Models\LearnerCertificate;
use App\Models\CourseApiLog;
use App\Models\CourseApiLearnerLog;
use App\Models\LearningPath;
use Illuminate\Http\Request;
use App\Models\SupportSetting;
use App\Models\EmailCredSettings;
use App\Services\SendGridService;
use App\Services\Reach360Service;
use Yajra\DataTables\DataTables;
use App\Models\User;
use App\Models\CourseEnrollment;
use App\Models\Course;
use App\Models\ScormSession;
use App\Models\CourseVersion;
use App\Models\CourseComplete;
use App\Models\CourseImport;
use App\Models\LearnerActivity;
use App\Models\LearnerActivityLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseApiController extends Controller
{
    //
    protected $sendGrid;
    protected $reach360;
    public function __construct(SendGridService $sendGrid)
    {
        $this->sendGrid = $sendGrid;
        $this->reach360 = new Reach360Service;
    }
    public function courseApiAjax(Reach360Service $reach)
    {
        //$coursesApi = $reach->getAllCourses();
        $courses = Course::where('imported', 1)->where('learners_count', '>', 0)->select(['id', 'title', 'articulate_courses_id', 'created_at'])->active(); // adjust fields
        return DataTables::of($courses)
            
            ->addColumn('import', function ($course) use ($reach) {
                $lastLog = CourseImport::where('course_id', $course['articulate_courses_id'])->first();
                if ($lastLog) {
                    if ($lastLog->status === 'processing') {
                        return '<button type="button" class="btn btn-sm btn-warning" disabled><span class="spinner-border spinner-border-sm me-1"></span> Importing...</button>';
                    } else if ($lastLog->status === 'pending') {
                        return '<button type="button" class="btn btn-sm btn-secondary" disabled>Pending</button>';
                    } else if ($lastLog->status === 'failed') {
                        return '<button type="button" class="btn btn-sm btn-danger import-learners" data-course-id="' . $course['articulate_courses_id'] . '">Retry</button>';
                    } else if ($lastLog->status === 'completed') {
                        return '<button type="button" class="btn btn-sm btn-success" disabled>Imported</button>';
                    }
                } else {
                    return '<button type="button" class="btn btn-sm btn-primary import-learners" data-course-id="' . $course['articulate_courses_id'] . '">
                        Import Learners
                    </button>';
                }
            })
            ->addColumn('import_status', function ($course) use ($reach) {
                $lastLog =CourseImport::where('course_id', $course['articulate_courses_id'])->first();
                if ($lastLog) {
                     return $lastLog->status
                        ? ucfirst($lastLog->status)
                        : 'N/A';

                    // $courseAfter   = $lastLog->learner_after;
                    // $expectedImportedCount = $lastLog->imported_learner;
                    // $learImportedCount = CourseApiLearnerLog::where('course_api_log_id', $lastLog->id)
                    //     ->where('learner_after', $courseAfter)->where('status', 1)->count();
                    // if ($learImportedCount !== (int) $expectedImportedCount) {
                    //     return 'Import incomplete. Imported ' . $learImportedCount . ' of ' . $expectedImportedCount . ' learners.';
                    // }
                    // return 'Last imported at: ' . $lastLog->created_at->format('Y-m-d H:i:s');
                } else {
                    return 'No import yet';
                }
            })
            ->addColumn('import_view', function ($course) use ($reach) {

                return '<a href="' . route('courseapi.view', ['courseId' => $course['id']]) . '" class="btn btn-sm btn-info">
                        View
                    </a>';
            })
            ->rawColumns(['import', 'import_status', 'import_view']) // IMPORTANT for HTML
            ->make(true);
    }
    public function courseApiAjaxLearner(Request $request)
    {
        $courseId = $request->input('course_id');

        $courseDb = Course::find($courseId);
        if (!$courseDb) {
            return DataTables::of(collect())->make(true);
        }

        $courseApiId = $courseDb->articulate_courses_id;

        $imported_users = CourseApiLearnerLog::where('course_api_id', $courseApiId);


        return DataTables::of($imported_users)
            ->setRowId(function ($user) {
                return 'row_' . $user->user->id;   //  fixes DT_RowId error
            })
            ->addColumn('learner_name', function ($user) {
                return '<u><a href="' .  route('learners.show', $user->user->id). '" class="ms-2">' . optional($user->user)->name ?? 'N/A' . '</a></u>';
            })
            ->addColumn('learner_email', function ($user) {
                return optional($user->user)->email ?? 'N/A';
            })
            ->editColumn('status', function ($user) {
                return $user->status == '1' ? 'Imported' : 'Exist' ;
            })
            ->rawColumns(['learner_name'])    
            ->make(true);
    }
    public function viewImportedLearners($courseId)
    {
        $page_title = 'Imported Learners';
        $course = Course::findOrFail($courseId);
        return view('courseapi.imported-learners', compact('page_title', 'course', 'courseId'));
    }
    public function importLeanersFromApi(Request $request)
    {
        try {
            $courseDbId = $request->input('course_id'); //  fixed
            if (!$courseDbId) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Course id is required'
                ], 400);
            }
            $dbCourse = Course::find($courseDbId);
            $articulate_courses_id = $dbCourse?->articulate_courses_id;
            if (!$articulate_courses_id) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'articulate_courses_id id is required'
                ], 400);
            }

            $learnerActivities = LearnerActivity::where('status', 1)->get();

            $learnersApi = $this->reach360->getAllLearnersApi($articulate_courses_id);
            $afterArr         = $learnersApi['afterArr'];
            $nextUrlArr       = $learnersApi['nextUrlArr'];
            $totalCollectArr  = $learnersApi['totalCollectArr'];
            $importCollectArr = $learnersApi['importCollectArr'];
            $allCollected     = $learnersApi['allCollected'] ?? [];

            foreach ($totalCollectArr as $index => $total) {
                // Insert/update course_api_logs
                $courseApiLog = CourseApiLog::updateOrCreate(
                    [
                        'course_api_id' => $articulate_courses_id,
                        'learner_after' => $afterArr[$index], // start / token-1 / token-2
                    ],
                    [
                        'course_id'        => $courseDbId,
                        'total_learner'    => $total,
                        'imported_learner' => $importCollectArr[$index],
                        'learner_next_url' => $index === 0 ? null : $nextUrlArr[$index - 1],
                        'learner_status'   => 1,   // set here
                        'status'           => 1,
                    ]
                );

                $courseApiLogId = $courseApiLog->id;
                // Insert learners into course_api_learner_logs
                $pageKey = $afterArr[$index]; // 'start', 'token-1', 'token-2', etc.
                if (!empty($allCollected[$pageKey]['collected'])) {
                    foreach ($allCollected[$pageKey]['collected'] as $learner) {
                        /* ------------------------------------
                         * USER
                        * -----------------------------------*/
                        $learnerUserId = $learner['userId'];
                        $user = User::firstOrCreate(
                            ['email' => $learner['email']],
                            [
                                'first_name' => $learner['firstName'] ?? '',
                                'last_name'  => $learner['lastName'] ?? '',
                                'name'       => trim(($learner['firstName'] ?? '') . ' ' . ($learner['lastName'] ?? '')),
                                'password'   => Hash::make('123456789'),
                                'created_by' => 1,
                                'status'     => 1,
                            ]
                        );

                        if ($user->wasRecentlyCreated) {
                            $user->assignRole('learner');
                        }
                        $userDbId = $user->id;
                        CourseApiLearnerLog::updateOrCreate(
                            [
                                'course_api_log_id' => $courseApiLogId,
                                'user_api_id'       => $learnerUserId,
                                'learner_after'       => $pageKey,
                            ],
                            [
                                'course_api_id' => $articulate_courses_id,
                                'course_id'     => $courseDbId,
                                'user_id'       => $userDbId, // If you have local learner ID, set here
                                'learner_after'       => $pageKey,
                                'status'        => 1,
                                'created_by'    => 1,
                            ]
                        );

                        /* ------------------------------------
                        * LEARNER DETAILS
                        * -----------------------------------*/
                        $getAllLrnFrmA = $this->reach360->getAllLearnerFromApiByUserId($learnerUserId);
                        $afterLrnArr         = $getAllLrnFrmA['afterArr'];
                        $nextUrlLrnArr       = $getAllLrnFrmA['nextUrlArr'];
                        $totalCollectLrnArr  = $getAllLrnFrmA['totalCollectArr'];
                        $importCollectLrnArr = $getAllLrnFrmA['importCollectArr'];
                        $allCollectedLrn     = $getAllLrnFrmA['allCollected'] ?? [];

                        foreach ($totalCollectLrnArr as $indlrn => $totallrn) {

                            $pageLnKey = $afterLrnArr[$indlrn]; // 'start', 'token-1', 'token-2', etc.
                            if (!empty($allCollectedLrn[$pageLnKey]['collected'])) {
                                foreach ($allCollectedLrn[$pageLnKey]['collected'] as $learnerDetails) {
                                    $progressStatus = match ($learnerDetails['status'] ?? null) {
                                        'Complete'    => 3,
                                        'In Progress' => 2,
                                        default       => 0,
                                    };

                                    $progress  = (int) ($learnerDetails['progress'] ?? 0);
                                    $quizScore = (int) ($learnerDetails['quizScorePercent'] ?? 0);

                                    /* ------------------------------------
                                    * COURSE ENROLLMENT
                                    * -----------------------------------*/
                                    $enrollment = CourseEnrollment::firstOrCreate(
                                        [
                                            'course_id' => $courseDbId,
                                            'user_id'   => $userDbId,
                                        ],
                                        [
                                            'progress'      => $progress,
                                            'passing_score' => 0,
                                            'quiz_score'    => $quizScore,
                                            'status'        => $progressStatus,
                                            'created_by'    => Auth::id(),
                                        ]
                                    );
                                    /** ------------------------------------ * SCORM SESSION * -----------------------------------*/
                                    $scormExists = ScormSession::where('course_enrollment_id', $enrollment->id)->exists();
                                    if ($scormExists) {
                                        continue;
                                    }
                                    /* ------------------------------------
                                    * COURSE VERSION
                                    * -----------------------------------*/
                                    $courseVersionId = CourseVersion::where([
                                        'course_id' => $courseDbId,
                                        'is_latest' => 1
                                    ])->value('id');
                                    /* ------------------------------------
                                    * CERTIFICATE SETTINGS
                                    * -----------------------------------*/
                                    $certificate = CertificateSettings::default()->first();
                                    if ($dbCourse->certificate_id) {
                                        $customCert = CertificateSettings::find($dbCourse->certificate_id);
                                        if ($customCert) {
                                            $certificate = $customCert;
                                        }
                                    }
                                    $learner_certificate = null;
                                    if ($progressStatus === 3) {
                                        $learner_certificate = LearnerCertificate::firstOrCreate(
                                            [
                                                'user_id'   => $userDbId,
                                                'course_id' => $courseDbId,
                                            ],
                                            [
                                                'certificate_settings_id' => $certificate->id,
                                                'date'                    => Carbon::now(),
                                            ]
                                        );
                                    }
                                    /* ------------------------------------
                                    * ACTIVITIES → SCORM
                                    * -----------------------------------*/
                                    foreach ($learnerActivities as $pageRow) {

                                        // ===============================
                                        // Page-level info
                                        // ===============================
                                        $pageAfter            = $pageRow->page_after;        // start / token-x
                                        $totalLearnerAct      = $pageRow->total_learner ?? 0;
                                        $importedLearnerAct   = $pageRow->imported_learner ?? 0;

                                        // ===============================
                                        // Session-level data
                                        // ===============================
                                        if (empty($pageRow->activity_data) || !is_array($pageRow->activity_data)) {
                                            continue;
                                        }

                                        foreach ($pageRow->activity_data as $session) {

                                            // Match learner + course
                                            if (
                                                ($session['userId'] ?? null) !== $learnerUserId ||
                                                ($session['courseId'] ?? null) !== $articulate_courses_id
                                            ) {
                                                continue;
                                            }

                                            // ===============================
                                            // Calculate values
                                            // ===============================
                                            $completion = ((int) ($session['quizScorePercent'] ?? 0) === 100) ? 1 : 0;

                                            $duration = !empty($session['duration'])
                                                ? (int) $this->convertIsoToSeconds($session['duration'])
                                                : 0;

                                            // ===============================
                                            // Create SCORM session
                                            // ===============================
                                            $scormSession = ScormSession::create([
                                                'user_id'              => $userDbId,
                                                'course_id'            => $courseDbId,
                                                'course_name'          => $dbCourse->title,
                                                'course_enrollment_id' => $enrollment->id,
                                                'course_version_id'    => $courseVersionId,
                                                'completion'           => $completion,
                                                'session_time'         => $duration,
                                                'score'                => (int) ($session['quizScorePercent'] ?? 0),
                                                'visited_lesson_count' => (int) ($session['numberOfLessonsCompleted'] ?? 0),
                                                'session_key'          => Str::random(15),
                                            ]);
                                            $logActivity = LearnerActivityLog::updateOrCreate(
                                                [
                                                    //  Match condition
                                                    'course_api_id'  => $articulate_courses_id,
                                                    'course_user_id' => $learnerUserId,
                                                    'activity_after' => $pageAfter,
                                                ],
                                                [
                                                    // Common fields
                                                    'course_id' => $courseDbId,
                                                    'user_id'   => $userDbId,
                                                    'status'    => 1,
                                                ]
                                            );

                                            //  Detect insert vs update
                                            if ($logActivity->wasRecentlyCreated) {
                                                //  INSERT case
                                                $logActivity->update([
                                                    'activity_status'  => 1,
                                                    'activity_message' => 'inserted',
                                                ]);
                                            } else {
                                                //  UPDATE case
                                                $logActivity->update([
                                                    'activity_status'  => 2,
                                                    'activity_message' => 'updated',
                                                ]);
                                            }

                                            // ===============================
                                            // Course completion
                                            // ===============================
                                            CourseComplete::firstOrCreate(
                                                ['session_id' => $scormSession->id],
                                                [
                                                    'user_id'        => $userDbId,
                                                    'course_id'      => $courseDbId,
                                                    'certificate_id' => $certificate->id,
                                                    'start_date'     => optional($enrollment->first_scorm_session)
                                                        ->created_at?->toDateString()
                                                        ?? now()->toDateString(),
                                                    'end_date'       => now()->toDateString(),
                                                ]
                                            );
                                        }
                                    }
                                    if ($progressStatus === 3 && $learner_certificate && $learner_certificate->wasRecentlyCreated) {
                                        $certificate_response = $this->generatePDF($learner_certificate->id);
                                        $learner_certificate->certificate_path = $certificate_response['file_url'];
                                        $learner_certificate->save();
                                    }
                                }
                            }
                        }
                    }
                }
            }
            return response()->json([
                'status'  => 'success',
                'message' => 'Import course learner activity successfully.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function importLeaners(Request $request)
    {
        try {

            /* ------------------------------------
         * VALIDATE INPUT
         * -----------------------------------*/
            $courseId = $request->input('course_id'); //  fixed
            if (!$courseId) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'course_id is required'
                ], 400);
            }

            $reach360 = new Reach360Service();

            $courseDb = Course::where('articulate_courses_id', $courseId)->first();
            if (!$courseDb) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Course not found'
                ], 404);
            }

            $courseDbId   = $courseDb->id;
            $courseDbName = $courseDb->title;

            /* ------------------------------------
         * FETCH LEARNERS & ACTIVITIES
         * -----------------------------------*/
            $learners = collect($reach360->getAllLearners($courseId))
                ->where('userId', '4650c041-e031-4c98-a35d-9ae4253cd08b') // processing 
                //->where('userId', '2cae4b47-6890-40fa-99ad-76d0583b528a') certificated 
                //->where('userId', '7edb5bcb-afe6-4196-a6b5-63a0b17f5c77') completed
                ->values();
            if (empty($learners)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => ' learner not found'
                ], 404);
            }
            $allActivity = collect($reach360->getAllActivity());
            foreach ($learners as $learner) {
                /* ------------------------------------
             * USER
             * -----------------------------------*/
                $user = User::firstOrCreate(
                    ['email' => $learner['email']],
                    [
                        'first_name' => $learner['firstName'] ?? '',
                        'last_name'  => $learner['lastName'] ?? '',
                        'name'       => trim(($learner['firstName'] ?? '') . ' ' . ($learner['lastName'] ?? '')),
                        'password'   => Hash::make('123456789'),
                        'created_by' => 1,
                        'status'     => 1,
                    ]
                );

                if ($user->wasRecentlyCreated) {
                    $user->assignRole('learner');
                }

                /* ------------------------------------
             * LEARNER DETAILS
             * -----------------------------------*/
                $learnerDetails = collect(
                    $reach360->getAllLearnerByUserId($learner['userId']) ?? []
                )->where('courseId', $courseId)->first();

                $progressStatus = match ($learnerDetails['status'] ?? null) {
                    'Complete'    => 3,
                    'In Progress' => 2,
                    default       => 0,
                };

                $progress  = (int) ($learnerDetails['progress'] ?? 0);
                $quizScore = (int) ($learnerDetails['quizScorePercent'] ?? 0);

                /* ------------------------------------
             * COURSE ENROLLMENT
             * -----------------------------------*/
                $enrollment = CourseEnrollment::firstOrCreate(
                    [
                        'course_id' => $courseDbId,
                        'user_id'   => $user->id,
                    ],
                    [
                        'progress'      => $progress,
                        'passing_score' => 0,
                        'quiz_score'    => $quizScore,
                        'status'        => $progressStatus,
                        'created_by'    => Auth::id(),
                    ]
                );
                /** ------------------------------------ * SCORM SESSION * -----------------------------------*/
                $scormExists = ScormSession::where('course_enrollment_id', $enrollment->id)->exists();
                if ($scormExists) {
                    continue;
                }
                /* ------------------------------------
             * COURSE VERSION
             * -----------------------------------*/
                $courseVersionId = CourseVersion::where([
                    'course_id' => $courseDbId,
                    'is_latest' => 1
                ])->value('id');

                /* ------------------------------------
             * CERTIFICATE SETTINGS
             * -----------------------------------*/
                $certificate = CertificateSettings::default()->first();

                if ($courseDb->certificate_id) {
                    $customCert = CertificateSettings::find($courseDb->certificate_id);
                    if ($customCert) {
                        $certificate = $customCert;
                    }
                }

                $learner_certificate = null;

                if ($progressStatus === 3) {
                    $learner_certificate = LearnerCertificate::firstOrCreate(
                        [
                            'user_id'   => $user->id,
                            'course_id' => $courseDbId,
                        ],
                        [
                            'certificate_settings_id' => $certificate->id,
                            'date'                    => Carbon::now(),
                        ]
                    );
                }

                /* ------------------------------------
             * ACTIVITIES → SCORM
             * -----------------------------------*/
                $activities = $allActivity
                    ->where('userId', $learner['userId'])
                    ->where('courseId', $courseId);

                foreach ($activities as $activity) {

                    $completion = ((int) ($activity['quizScorePercent'] ?? 0) === 100) ? 1 : 0;

                    $duration = !empty($activity['duration'])
                        ? (int) $this->convertIsoToSeconds($activity['duration'])
                        : 0;

                    $scormSession = ScormSession::create([
                        'user_id'              => $user->id,
                        'course_id'            => $courseDbId,
                        'course_name'          => $courseDbName,
                        'course_enrollment_id' => $enrollment->id,
                        'course_version_id'    => $courseVersionId,
                        'completion'           => $completion,
                        'session_time'         => $duration,
                        'score'                => (int) ($activity['quizScorePercent'] ?? 0),
                        'visited_lesson_count' => (int) ($activity['numberOfLessonsCompleted'] ?? 0),
                        'session_key'          => Str::random(15),
                    ]);

                    CourseComplete::firstOrCreate(
                        ['session_id' => $scormSession->id],
                        [
                            'user_id'        => $user->id,
                            'course_id'      => $courseDbId,
                            'certificate_id' => $certificate->id,
                            'start_date'     => optional($enrollment->first_scorm_session)->created_at?->toDateString() ?? now()->toDateString(),
                            'end_date'       => now()->toDateString(),
                        ]
                    );
                }

                /* ------------------------------------
             * CERTIFICATE PDF
             * -----------------------------------*/
                if ($learner_certificate && $learner_certificate->wasRecentlyCreated) {
                    $certificate_response = $this->generatePDF($learner_certificate->id);
                    $learner_certificate->certificate_path = $certificate_response['file_url'];
                    $learner_certificate->save();
                }
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Import course learner activity successfully.'
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function importAllActivities(Request $request)
    {
        try {
            $getAllActivityApiData = $this->reach360->getAllActivityApi();
            $allCollected     = $getAllActivityApiData['allCollected'] ?? [];
            $totalCollectArr = $getAllActivityApiData['totalCollectArr'] ?? [];
            $importCollectArr = $getAllActivityApiData['importCollectArr'] ?? [];
            $afterArr        = $getAllActivityApiData['afterArr'] ?? [];
            foreach ($afterArr as $index => $pageAfter) {
                $pageData = $allCollected[$pageAfter]['collected'] ?? [];
                LearnerActivity::updateOrCreate(
                    [
                        'page_after' => $pageAfter,   // start / NQ==
                    ],
                    [
                        'activity_data'    => $pageData, // FULL ARRAY
                        'total_learner'    => $totalCollectArr[$index] ?? 0,
                        'imported_learner' => $importCollectArr[$index] ?? 0,
                        'status'           => 1,
                    ]
                );
            }
            return redirect()->route('courseapi.index')->with('success', 'All activities imported successfully.');
        } catch (\Exception $e) {
            return redirect()->route('courseapi.index')->with('error', 'Something went wrong.');
        }
    }
    public function index()
    {
        $page_title = 'Course API';
        $supportSettings = SupportSetting::where('id', 1)->first();
        return view('courseapi.index', compact('page_title', 'supportSettings'));
    }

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

    private function generatePDF($learner_certificate_id, $type = 'course')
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

        if (!file_exists(storage_path('app/public/certificates'))) {
            mkdir(storage_path('app/public/certificates'), 0777, true); // create with full permissions, recursively
        }
        // Force remove the file first
        if (file_exists($path)) {
            @unlink($path); // The @ suppresses any error if file is locked
        }
        $pdf->save($path);
        return [
            'file_url' => asset("storage/certificates/{$filename}"),
            'file_path' => $path,
            'filename' => $filename,
        ];
    }
}
