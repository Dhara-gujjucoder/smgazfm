<?php

namespace App\Http\Controllers;

use App\Exports\SingleLearnerExport;
use App\Imports\UsersImport;
use App\Jobs\GeneralCronJob;
use App\Mail\LearnerRegistrationMail;
use App\Models\Category;
use App\Models\CategoryConnection;
use App\Models\Company;
use App\Models\Course;
use App\Models\CourseComplete;
use App\Models\CourseEnrollment;
use App\Models\Department;
use App\Models\Document;
use App\Models\Group;
use App\Models\GroupManager;
use App\Models\GroupUser;
use App\Models\LearnerCertificate;
use App\Models\LearningPath;
use App\Models\LearningPathCourse;
use App\Models\LearningPathEnrollment;
use App\Models\MSHACheckboxField;
use App\Models\MshaTrainingType;
use App\Models\MSHAForms;
use App\Models\MshaFormSetting;
use App\Models\NotificationMaster;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\ResourceCategory;
use App\Models\ResourceDocument;
use App\Models\ResourceDocumentLearner;
use App\Models\ScheduleInstructor;
use App\Models\ScheduleTemplate;
use App\Models\ScormSession;
use App\Models\TaskManagement;
use App\Models\TaskTrainingCertificate;
use App\Models\TrainingLocation;
use App\Models\TrainingSchedule;
use App\Models\TrainingScheduleLearner;
use App\Models\User;
use App\Models\UserDeactiveHistory;
use App\Models\UserNotification;
use App\Services\LearnerDataTableService;
use App\Services\SendGridService;
use App\Services\UserRoleConversionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;
use Yajra\DataTables\Facades\DataTables;


class LearnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $sendGrid;
    public function __construct(SendGridService $sendGrid)
    {
        $this->sendGrid = $sendGrid;
    }

    public function index(Request $request, LearnerDataTableService $dataTableService)
    {
        $data['page_title'] = 'Learners';
        $data['learner'] = User::find(auth()->id());
        $data['groups'] = Group::where('status', 1)->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
        })->get();

        $data['categories'] = Category::query()->when(auth()->user()->hasRole('manager'), function ($q) {
            $groupIds = auth()->user()->group_managers->pluck('id');
            $categoryIds = Group::whereIn('id', $groupIds)
                ->with('categories:id')
                ->get()
                ->pluck('categories')
                ->flatten()
                ->pluck('id')
                ->unique()
                ->toArray();

            $q->whereIn('id', $categoryIds);
        })
            ->active()->get();
        $data['companies'] = Company::where('status', 1)->orderBy('name')->get();
        $data['sites'] = TrainingLocation::where('status', 1)->where('is_primary', 1)->orderBy('title')->get();
        $data['rooms'] = Department::where('status', 1)->orderBy('title')->get();
        $data['admin_roles'] = Role::whereIn('id', [1, 2, 6])->get();
        // dd($data['rooms']);
        if ($request->ajax()) {
            return $dataTableService->get($request);
        }
        return view('learner.index', $data);
    }

    public function get_rooms($id)
    {
        $siteIds = User::parseIdList($id);
        $rooms = Department::whereIn('primary_location_id', $siteIds ?: [0])
            ->where('status', 1)
            ->orderBy('title')
            ->get();

        return response()->json($rooms);
    }

    // public function all_certificates($id)
    // {
    //     $certificates = LearnerCertificate::where('learner_id', $id);

    //     return datatables()->of($certificates)
    //         ->addColumn('file_path', function ($row) {
    //             return '<a href="' . $row->file_path . '" target="_blank">View</a>';
    //         })
    //         ->rawColumns(['file_path'])
    //         ->make(true);
    // }


    public function fetchCompanies()
    {
        $companies = Company::where('status', 1)->orderBy('name')->get();

        return response()->json([
            'status' => true,
            'companies' => $companies
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $isHourly = $request->learner_type == 2;
        $emailProvided = !empty($request->email);
        $passwordProvided = !empty($request->password);

        $request->merge([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
        ]);

        $request->validate([
            'payroll_id' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ($isHourly && !$emailProvided) ? 'nullable' : 'required|email|unique:users',
            'phone' => 'nullable|string|max:255',
            'group_id' => 'exists:groups,id',
            'password' => ($isHourly && !$passwordProvided) ? 'nullable' : 'required|min:8|confirmed',
            'status' => 'required||in:0,1',
        ]);

        if ($isHourly && !$emailProvided) {
            do {
                $generatedEmail = Str::random(20) . '@learner.com';
            } while (User::where('email', $generatedEmail)->exists());
            $email = $generatedEmail;
        } else {
            $email = $request->email;
        }

        $plainPassword = ($isHourly && !$passwordProvided) ? Str::random(12) : $request->password;

        $user = User::create([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
            'user_msha_id' => $request->user_msha_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'phone' => $request->phone,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'status' => $request->status,
            'learner_type' => $request->learner_type,
            'primary_location_id' => User::implodeIdList($request->primary_location_id),
            'dept_id' => User::implodeIdList($request->dept_id),
            'job_title' => $request->job_title ?? '',
            'profile_path' => $request->hasFile('profile_photo')
                ? storeImage($request->file('profile_photo'), 'learner-avatars', 'learner_' . time())
                : null,
            'email_verified_at' => now(),
            'created_by' => Auth::id(),
        ]);

        // Company
        if ($request->company_id) {
            User::where('id', $user->id)->update(['company_id' => $request->company_id]);
        } else if ($request->company_name) {
            $company_id = Company::where('name', $request->company_name)->value('id');
            if ($company_id) {
                User::where('id', $user->id)->update(['company_id' => $company_id]);
            } else {
                $company = Company::create([
                    'name' => $request->company_name,
                    'status' => 1,
                ]);
                User::where('id', $user->id)->update(['company_id' => $company->id]);
            }
        }

        if ($request->has('category_id')) {
            //store and update categories for the path
            foreach ((array) $request->category_id as $categoryId) {
                CategoryConnection::updateOrCreate(
                    [
                        'ref_id'      => $user->id,
                        'category_id' => $categoryId,
                        'ref_type'    => 3, // 3 = learner
                    ],
                    [
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        if ($request->group_id) {
            foreach ($request->group_id as $key => $value) {
                // Insert into group_users table
                GroupUser::create([
                    'user_id' => $user->id,
                    'group_id' => $value,
                ]);
            }
        }
        $manager_ids = [];
        $user->assignRole('learner');

        if ($request->scheduling_role) {
            $user->assignRole($request->scheduling_role);
        }

        if ($request->group_id) {
            $manager_ids = GroupManager::whereIn('group_id', $request->group_id)
                ->get()
                ->pluck('user_id')
                ->toArray();        // dd($manager_ids);
        }
        //Notification
        sendMultiRoleNotification(
            [1, 2],
            2,
            [
                'createdby' => auth()->user()->name,
                'username' => $request->first_name . ' ' . $request->last_name
            ],
            'learners.index',
            [],
            [],
            $manager_ids
        );
        try {
            $data = [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ];
            // Mail::to($user->email)->send(new LearnerRegistrationMail($data));
            $to = $user->email;
            $subject = getemailnotification(1)->email_subject;
            $htmlContent = view('emails.learner_registration', ['data' => $data])->render();
            if (getemailnotification(1)->email_status == 1) {
                $response = GeneralCronJob::dispatch($to, $subject, $htmlContent);
            }

            Log::Info('Email sent to ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Error sending email to ' . $user->email . ': ' . $e->getMessage());
            return 'Failed to send test email: ' . $e->getMessage();
        }

        //Mail
        $data = [
            'name' => 'Admin',
            'learner_name' => $user->name,
        ];

        $to = User::role(['admin', 'super_admin'])->active()->pluck('email')->diff([auth()->user()->email])->toArray();
        $subject = getemailnotification(14)->email_subject;
        $htmlContent = view('emails.learner_add_for_all_email', ['data' => $data])->render();
        $sendGrid = new SendGridService();

        if (getemailnotification(14)->email_status == 1) {
            GeneralCronJob::dispatch($to, $subject, $htmlContent);
        }

        return response()->json(['success' => true, 'message' => 'Learner added successfully', 'learner' => $user]);
    }

    public function verify($id)
    {
        $learner = User::find($id);
        $learner->email_verified_at = now();
        $learner->status = 1;
        $learner->save();
        return response()->json(['success' => true, 'message' => 'Learner verified successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $learner_id)
    {
        $learner = User::withTrashed()->findOrFail($learner_id);
        $data['learner'] = $learner->load('groups');
        $data['page_title'] = 'Learner Analysis';
        $data['courses'] =  Course::get();
        $data['certificate_status'] = $learner->certificate_status;

        $data['progress'] = $this->learnerProgress($learner->id);

        if ($request->ajax()) {
            $data = CourseEnrollment::query()
                ->select('course_enrollments.*')
                ->where('course_enrollments.user_id', $learner->id)
                ->with(['course', 'scorm_sessions.course_enrollment'])

                //filters
                ->when($request->course_ids, function ($query) use ($request) {
                    $query->whereIn('course_enrollments.course_id', $request->course_ids);
                })->withTrashed();

            // Get total count **after filters applied**
            $filteredCount = $data->count();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $show_btn = '<a href="' . route('users.show', $row->user_id) . '"
                    class="btn btn-outline-info btn-sm"><i class="bi bi-eye-fill"></i> ' . __('Show') . '</a>';

                    $action_btn = '<div class="action_btn">';


                    return $action_btn . '</div>';
                })
                ->editColumn('course.title', function ($row) {
                    return "<a class='text-link-unline' href=\"" . route('course.show', $row->course->id) . "\">" . $row->course->title .
                        "</a>" . ($row->course->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "") .
                        ($row->course->publish == 0 ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : "");
                })
                ->addColumn('details', function ($row) {
                    $sessions = $row->scorm_sessions;
                    if ($sessions->isEmpty()) {
                        return ''; // No button if there are no SCORM sessions
                    }

                    $course_enrollment = $row;
                    $course = $row->course;
                    // Render the Blade view for the accordion content
                    return view('scorm.details', compact('sessions', 'course_enrollment', 'course'))->render();
                })
                ->editColumn('updated_at', function ($row) {
                    return $row->last_scorm_session?->created_at?->format('d M Y, h:i A') ?? '';
                })
                ->addColumn('quiz', function ($query) {
                    return $query->quiz ?? '';
                })
                ->orderColumn('quiz', function ($query, $direction) {
                    $query->orderBy('quiz_score', $direction);
                })

                ->addColumn('duration', function ($row) {
                    return convertSecondsToHuman($row->scorm_sessions->sum('session_time'));
                })
                ->editColumn('status', function ($row) {
                    $status = '<div class="table-status-cell">' . $row->statusBadge();

                    if ($row->status == 3 && $row->learner_certificate && $row->course->certificate_status == 1) {
                        $encryptedId = encrypt($row->learner_certificate->id);
                        $status .= '<a class="text-link-unline" href="' . route('certi.download', ['id' => $encryptedId]) . '" download>Certificate<i class="ti ti-download"></i></a>';
                        if (auth()->user()->hasRole('super_admin')) {
                            $status .= '<a data-id="' . $encryptedId . '" class="btn btn-outline-warning btn-sm table-sm-btn bluebg sendcertificate"
                            data-bs-toggle="tooltip" data-html="true" data-bs-placement="top" title="Regenerate the certificate and resend it to the learner">Regenerate</a>';
                        }
                    }
                    return $status . '</div>';
                })
                ->editColumn('status_2', function ($row) {
                    $status = $row->statusBadge();
                    return strip_tags($status);
                })
                ->editColumn('enroll_date', function ($row) {
                    return $row->created_at?->format('d M Y, h:i A') . (($row->via_self) ? ' <i class="ti ti-user-check" data-bs-toggle="tooltip" data-bs-placement="top" title="Self Enrolled"></i>' : '');
                })
                ->with('filteredCount', $filteredCount) // Pass filtered count to the response
                ->rawColumns(['action', 'status', 'course.title', 'details', 'quiz', 'enroll_date'])
                ->make(true);
        }
        return view('learner.detail', $data);
    }

    /**
     * Display the specified resource.
     */
    public function learner_activity(Request $request, $user_id)
    {
        $user = User::withTrashed()->findOrFail($user_id);
        $data['learner'] = $user->load('groups');
        $data['page_title'] = 'Learner Report';
        $data['courses'] =  Course::active()->get();
        $data['certificate_status'] = $user->certificate_status;
        $data['progress'] = $this->learnerProgress($user->id);

        if ($request->ajax()) {
            $query = ScormSession::where('user_id', $user->id)->
                //filters
                when($request->date_range && $request->date_range != 'all', function ($query) use ($request) {
                    $query->where('scorm_sessions.updated_at', '>=', now()->subDays($request->date_range));
                })
                ->when($request->course_ids, function ($query) use ($request) {
                    $query->whereIn('course_id', $request->course_ids);
                });

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('user.name', function ($query) {
                    return "<div class='brand-div'>
                                <div class='brand-icon'><img src=" . getProfileImage($query->user->profile_path, $query->user->name) . " alt=''></div>
                                <div class='brand-info table-hed-title'>
                                    <h6><a href=" . route('learners.show', $query->user->id) . "  class='text-link-unline'>" . htmlspecialchars($query->user->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                                </div>
                            </div>";
                })

                ->addColumn('course.title', function ($query) {
                    return "<a class='text-link-unline' href=\"" . route('course.show', $query->course_id) . "\">" . $query->course->title . "</a>" .
                        ($query->course->publish == 0 ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : "");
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
                    return $status . '</div>';
                })
                ->editColumn('completion_2', function ($query) {
                    $status = $query->status_display;

                    return strip_tags($status);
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

                ->editColumn('updated_at', function ($query) {
                    return $query->updated_at->format('d M Y, h:i A');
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
                ->rawColumns(['completion', 'user.name', 'quiz', 'course.title'])
                ->make(true);
        }
        return view('learner.activity', $data);
    }

    // Training Report
    public function learner_training_report(Request $request, $id)
    {
        return redirect()->route('learners.show', $id);

        $data['progress'] = $this->learnerProgress((int) $id);
        $data['page_title'] = 'Learner Training Report';
        $data['learner'] = User::withTrashed()->with('training_schedules')->find($id);
        $data['schedule_templates'] = ScheduleTemplate::active()->get();
        // $data['rooms'] = TrainingLocation::active()->get();

        $data['rooms'] = TrainingLocation::active()->whereNull('primary_location_id') // parents
            ->with(['subLocations' => function ($q) {
                $q->where('is_primary', 0)->active();
            }])
            ->get();

        $data['schedule_ids'] = TrainingScheduleLearner::where('user_id', $id) //->where('invitation_status', 2)
            ->when($request->input('filter_invi_status'), function ($query) use ($request, $id) {
                $status = $request->input('filter_invi_status');
                $statuses = array_map('intval', is_array($status) ? $status : [$status]);

                if (array_intersect($statuses, [1, 2, 3])) {
                    $query->where('is_self_enrolled', 0)->whereIn('invitation_status', $statuses);
                }
                if (in_array(4, $statuses)) {
                    $query->where('is_self_enrolled', 1);
                }
            })->pluck('schedule_id')->toArray();
        $data['all_trainings'] = TrainingSchedule::visibleTo()->whereIn('id', $data['schedule_ids']);
        $data['certificate_status'] = $data['learner']->certificate_status;
        if ($request->ajax()) {
            if ($request->boolean('isLearnerExport')) {
                $learner = User::where('id', $id)->first();
                Excel::store(new SingleLearnerExport($learner), 'schedule_learner-' . date('dmY') . '.xlsx', 'public');
                return response()->json([
                    'file_url' => asset('storage/' . 'schedule_learner-' . date('dmY') . '.xlsx')
                ]);
            }
            $data['all_trainings'] = $data['all_trainings']
                ->when($request->input('filter_status'), function ($query) use ($request) {
                    $query->whereIn('status', $request->input('filter_status'));
                })
                ->when($request->search, function ($query) use ($request) {
                    $query->whereHas('template', function ($q) use ($request) {
                        $q->where('title', 'like', "%{$request->search}%");
                    });
                })
                ->when($request->input('filter_template') && $request->input('filter_template') != 'all', function ($query) use ($request) {
                    $query->where('template_id', $request->input('filter_template'));
                })
                ->when($request->input('filter_room') && $request->input('filter_room') != 'all', function ($query) use ($request) {
                    $query->where('room_id', $request->input('filter_room'));
                })
                /*->when($request->filter_room && $request->filter_room != 'all', function ($q) use ($request) {
                    dd('yeees');
                    $location = TrainingLocation::with('subLocations')->find($request->filter_room);
                    if ($location->subLocations->count() > 0) {
                        $q->whereIn('room_id', $location->subLocations->pluck('id'));
                    } else {
                        $q->where('room_id', $request->filter_room);
                    }
                })*/

                ->when($request->input('from_date'), function ($query) use ($request) {
                    $query->where('scheduled_on', '>=', $request->input('from_date'));
                })
                ->when($request->input('to_date'), function ($query) use ($request) {
                    $query->where('scheduled_on', '<=', $request->input('to_date'));
                })->paginate(config('custom.pagination_limit'));
            return response()->json(['html' => view('learner.training_report_learner_list', ['all_trainings' => $data['all_trainings'], 'learner' => $data['learner']])->render()]);
        }
        return view('learner.training_report', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $learner)
    {
        $learner->load('groups', 'categories', 'company');
        $payload = $learner->toArray();
        $payload['site_ids'] = $learner->siteIdList();
        $payload['department_ids'] = $learner->departmentIdList();

        return response()->json($payload);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $learner)
    {
        $request->merge([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
        ]);

        $request->validate([
            'payroll_id' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $learner->id,
            'phone' => 'nullable|string|max:255',
            'group_id' => 'exists:groups,id',
        ]);

        $updateData = [
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
            'user_msha_id' => $request->user_msha_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password ? bcrypt($request->password) : $learner->password,
            'status' => $request->status,
            'primary_location_id' => User::implodeIdList($request->primary_location_id),
            'dept_id' => User::implodeIdList($request->dept_id),
            'job_title' => $request->job_title ?? '',
            'learner_type' => $request->learner_type,
            // 'company_id' => $request->learner_type != 1 ? $request->company_id : null,
            // 'company' => $request->learner_type != 1 ? $request->company : null,
            'profile_path' => $request->hasFile('profile_photo')
                ? storeImage($request->file('profile_photo'), 'learner-avatars', 'learner_' . time())
                : null,
        ];

        //To check the fields based on changed and send the notification
        // $fieldsToCheck = [
        //     'first_name' => $request->first_name,
        //     'last_name' => $request->last_name,
        //     'email' => $request->email,
        //     'phone' => $request->phone,
        //     'status' => $request->status,
        // ];

        // $currentData = $learner->only(array_keys($fieldsToCheck));
        // $differences = array_diff_assoc($fieldsToCheck, $currentData);

        //Messages
        // $fieldLabels = [
        //     'first_name' => 'First name',
        //     'last_name' => 'Last name',
        //     'email' => 'Email',
        //     'phone' => 'Phone',
        //     'status' => 'Status',
        // ];

        // $messages = [];
        // foreach ($differences as $field => $newValue) {
        //     $oldValue = $currentData[$field];
        //     $messages[] = "{$fieldLabels[$field]} changed from '{$oldValue}' to '{$newValue}'";
        // }

        // // Check for password change
        // if ($request->password) {
        //     $messages[] = "Password changed";
        // }

        if ($request->hasFile('profile_photo')) {
            // $messages[] = "Profile photo changed";
            $existingImagePath = User::where('id', $learner->id)->value('profile_path');
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'learner-avatars');
            }
            $updateData['profile_path'] = storeImage($request->file('profile_photo'), 'learner-avatars', 'learner_' . time());
        }

        //Group Comparison
        // $currentGroupIds = array_filter($learner->groups()->pluck('group_id')->toArray());
        // $currentGroupNames = Group::whereIn('id', $currentGroupIds)->pluck('name')->sort()->values()->toArray();

        // $newGroupIdsRaw = is_array($request->group_id) ? $request->group_id : [$request->group_id];
        // $newGroupIds = array_filter($newGroupIdsRaw, function ($id) {
        //     return !is_null($id) && $id !== '';
        // });
        // $newGroupNames = Group::whereIn('id', $newGroupIds)->pluck('name')->sort()->values()->toArray();

        // // Only add message if group names are actually different and at least one is not empty
        // if (
        //     (!empty($currentGroupNames) || !empty($newGroupNames)) &&
        //     ($currentGroupNames !== $newGroupNames)
        // ) {
        //     $messages[] = "Group changed from '" . implode(', ', $currentGroupNames) . "' to '" . implode(', ', $newGroupNames) . "'";
        // }


        // if (!empty($messages)) {

        //     // Log::info('User data changed: ' . implode(', ', $messages));
        //     sendRoleBasedNotification(1, 6,
        //         [
        //             'editedby' => auth()->user()->name,
        //             'alldetails' => implode('<br>', $messages)
        //         ],
        //         'learners.index'
        //     );
        // }

        $learner->update($updateData);

        // dd($request->learner_type);
        // Company
        if ($request->learner_type != 1) {

            $learner->syncRoles('learner');

            if ($request->company_id) {
                User::where('id', $learner->id)->update(['company_id' => $request->company_id]);
            } else if ($request->company_name) {
                $company_id = Company::where('name', $request->company_name)->value('id');
                if ($company_id) {
                    User::where('id', $learner->id)->update(['company_id' => $company_id]);
                } else {
                    $company = Company::create([
                        'name' => $request->company_name,
                        'status' => 1,
                    ]);
                    User::where('id', $learner->id)->update(['company_id' => $company->id]);
                }
            } else {
                User::where('id', $learner->id)->update(['company_id' => null]);
            }
        } else {
            User::where('id', $learner->id)->update(['company_id' => null]);
            $learner->syncRoles('learner');
        }


        if ($request->learner_type == 1 || $request->learner_type == 3) {
            if ($request->scheduling_role) {
                $learner->assignRole($request->scheduling_role);
            }
        }
        //store and update categories for the path
        foreach ((array) $request->category_id as $categoryId) {
            CategoryConnection::updateOrCreate(
                [
                    'ref_id'      => $learner->id,
                    'category_id' => $categoryId,
                    'ref_type'    => 3, // 3 = learner
                ],
                [
                    'updated_at'  => now(),
                ]
            );
        }

        // Step 2: Remove the ones not in request
        CategoryConnection::where('ref_id', $learner->id)
            ->where('ref_type', 3)
            ->whereNotIn('category_id', (array) $request->category_id)
            ->delete();

        $learner->groups()->sync($request->group_id);

        if ($request->status == 0) {
            UserDeactiveHistory::create([
                'user_id' => $learner->id,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Learner updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $learner)
    {
        // Based on User activity it will be either softdelete or force delete
        $scormCount = ScormSession::where('user_id', $learner->id)->count();
        if ($scormCount > 0) {
            $learner->Delete();
        } else {
            //Delete all the related data if no activity is present
            try {
                DB::beginTransaction();
                $existingImagePath = User::where('id', $learner->id)->value('profile_path');
                if ($existingImagePath) {
                    //if existing image is present then Unlink it
                    $fileName = basename($existingImagePath);
                    unlinkFile($fileName, 'learner-avatars');
                }
                GroupUser::where('user_id', $learner->id)->forceDelete();
                CourseEnrollment::where('user_id', $learner->id)->forceDelete();
                LearningPathEnrollment::where('user_id', $learner->id)->forceDelete();
                CategoryConnection::where('ref_id', $learner->id)->where('ref_type', 3)->forceDelete();
                TrainingScheduleLearner::where('user_id', $learner->id)->forceDelete();
                ResourceDocumentLearner::where('user_id', $learner->id)->forceDelete();


                LearnerCertificate::where('user_id', $learner->id)->forceDelete();
                MSHAForms::where('user_id', $learner->id)->forceDelete();
                QuizAttempt::where('user_id', $learner->id)->forceDelete();
                ScheduleInstructor::where('instructor_id', $learner->id)->forceDelete();
                TaskTrainingCertificate::where('user_id', $learner->id)->forceDelete();
                UserDeactiveHistory::where('user_id', $learner->id)->forceDelete();
                UserNotification::where('created_for', $learner->id)->forceDelete();

                $learner->forceDelete();
                DB::commit();
            } catch (Throwable $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Failed to delete the learner. Please try again.');
            }
        }
        return redirect()->route('learners.index')->with('success', 'Learner deleted successfully.');
    }

    public function deleteImage(Request $request)
    {
        $user = User::find($request->user_id);
        $existingImagePath = User::where('id', $user->id)->value('profile_path');
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'learner-avatars');
        }
        $user->update(['profile_path' => null]);
        return response()->json(['success' => true, 'message' => 'Profile image deleted successfully']);
    }

    public function searchLearners(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $exclude_ids = $this->resolveLearnerSearchExcludeIds($request);

        if (strlen($search) < 2) {
            if ($request->has('page')) {
                return response()->json([
                    'learners' => [],
                    'has_more' => false,
                    'page' => 1,
                ]);
            }

            return response()->json([]);
        }

        $query = $this->buildLearnerSearchQuery($search, $exclude_ids);

        if ($request->has('page')) {
            $limit = (int) Config::get('custom.course_enroll_search_limit', 20);
            $paginated = (clone $query)
                ->select(['id', 'name', 'email', 'profile_path'])
                ->orderBy('name')
                ->paginate($limit, ['*'], 'page', max(1, (int) $request->input('page', 1)));

            $learners = $paginated->getCollection()->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'profile_image' => getProfileImage($user->profile_path, $user->name),
                ];
            })->values();

            return response()->json([
                'learners' => $learners,
                'has_more' => $paginated->hasMorePages(),
                'page' => $paginated->currentPage(),
            ]);
        }

        return response()->json($query->get());
    }

    private function resolveLearnerSearchExcludeIds(Request $request): array
    {
        if ($request->type == 'course' && $request->filled('course_id')) {
            return CourseEnrollment::where('course_id', $request->course_id)
                ->pluck('user_id')
                ->toArray();
        }

        if ($request->type == 'learning_path' && $request->filled('learning_path_id')) {
            return LearningPathEnrollment::where('learning_path_id', $request->learning_path_id)
                ->pluck('user_id')
                ->toArray();
        }

        return [];
    }

    private function buildLearnerSearchQuery(string $search, array $exclude_ids)
    {
        return User::query()
            ->when(auth()->user()->hasRole('manager'), function ($query) {
                $userIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id')->toArray())
                    ->pluck('user_id')
                    ->toArray();
                $query->whereIn('id', $userIds);
            })
            ->where(function ($query) {
                $query
                    ->whereHas('roles', function ($q) {
                        $q->where('name', 'learner');
                    }, '=', 1)
                    ->orWhereDoesntHave('roles', function ($q) {
                        $q->where('name', 'learner');
                    });
            })
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->when(!empty($exclude_ids), fn($query) => $query->whereNotIn('id', $exclude_ids))
            ->where('status', 1)
            ->whereNotIn('learner_type', [0]);
    }

    public function deactive($id)
    {
        $learner = User::find($id);
        if (!$learner) {
            return response()->json(['success' => false, 'msg' => 'learner not found'], 404);
        }
        $learner->update(['status' => 0]);
        UserDeactiveHistory::create([
            'user_id' => $id,
        ]);
        return response()->json(['success' => true, 'msg' => 'Learner Status Deactivated']);
    }

    public function isDeletable($id)
    {
        $restrictionDetails = [];

        $scormCount = ScormSession::where('user_id', $id)->count();
        //Reusing the code
        $groupIds = GroupUser::where('user_id', $id)->pluck('group_id')->toArray();
        $groupcount = count($groupIds);

        if ($groupcount > 0) {
            $groupNames = Group::whereIn('id', $groupIds)->pluck('name')->toArray();
            if (!empty($groupNames)) {
                $restrictionDetails['Groups'] = $groupNames;
            }
        }

        $courseIds = CourseEnrollment::where('user_id', $id)->where('learning_path_id', null)->pluck('course_id')->toArray();
        $coursecount = count($courseIds);

        if ($coursecount > 0) {
            $courseTitles = Course::whereIn('id', $courseIds)->pluck('title')->toArray();
            if (!empty($courseTitles)) {
                $restrictionDetails['Courses'] = $courseTitles;
            }
        }

        $learningPathIds = LearningPathEnrollment::where('user_id', $id)->pluck('learning_path_id')->toArray();
        $learningPathCount = count($learningPathIds);

        if ($learningPathCount > 0) {
            $learningPathTitles = LearningPath::whereIn('id', $learningPathIds)->pluck('title')->toArray();
            if (!empty($learningPathTitles)) {
                $restrictionDetails['Learning Paths'] = $learningPathTitles;
            }
        }

        $categoryconnections = CategoryConnection::where('ref_id', $id)->where('ref_type', 3)->count();
        if ($categoryconnections > 0) {
            $categoryIds = CategoryConnection::where('ref_id', $id)->where('ref_type', 3)->pluck('category_id')->toArray();
            $categoryNames = Category::whereIn('id', $categoryIds)->pluck('title')->toArray();
            if (!empty($categoryNames)) {
                $restrictionDetails['Categories'] = $categoryNames;
            }
        }

        $documentconnections = ResourceDocumentLearner::where('user_id', $id)->count();
        if ($documentconnections > 0) {
            $documentIds = ResourceDocumentLearner::where('user_id', $id)->pluck('resource_document_id')->toArray();
            $documentNames = ResourceDocument::whereIn('id', $documentIds)->pluck('doc_title')->toArray();
            if (!empty($documentNames)) {
                $restrictionDetails['Documents'] = $documentNames;
            }
        }

        $training_schedule = TrainingScheduleLearner::where('user_id', $id)->count();

        //Upto here

        if ($scormCount > 0) {
            $htmlMessage = '
                <div><div>
                    <p>
                        This user has multiple enrollments. Below is the complete list of their active enrollments
                    </p>';

            if (!empty($restrictionDetails) || $training_schedule > 0) {
                $htmlMessage .= '<div>';
                $htmlMessage .= '<ul>';
                foreach ($restrictionDetails as $type => $names) {
                    $htmlMessage .= '<li class="heading-cls"><span class="content-name">' . $type . ' (' . count($names) . '):</span>';
                    $htmlMessage .= '<ul  class="sub-heading">';
                    foreach ($names as $name) {
                        // Ensure name/title is safely encoded for HTML display
                        $htmlMessage .= '<li>' . htmlspecialchars($name) . '</li>';
                    }
                    $htmlMessage .= '</ul></li>';
                }
                if ($training_schedule > 0) {
                    $htmlMessage .= '<li class="heading-cls"><span class="content-name"> Trainings : </span>';
                    $isOrAre = ($training_schedule == 1) ? 'is' : 'are';
                    $trainingWord = ($training_schedule == 1) ? 'training' : 'trainings';
                    $htmlMessage .= '<ul  class="sub-heading"><li> There ' . $isOrAre . ' <b>' . $training_schedule . '</b> ' . $trainingWord . ' assign to this user.</li>';
                }
                $htmlMessage .= '</ul></div>';
            }

            $htmlMessage .= '</div>';
            $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> This user has already performed certain activities within the system. As a result, you can no longer delete them you can only inactivate them.</p></div></div>';

            // Return the HTML message
            return response()->json([
                'is_deletable' => false,
                'message' => $htmlMessage,
            ]);
        } else {
            // If no activities are found, check all the other enrollments and give information and allow deletion
            if (!empty($restrictionDetails) || $training_schedule > 0) {
                $htmlMessage = '<div><p>This user has multiple enrollments. Below is the complete list of their active enrollments</p>';
                $htmlMessage .= '<div>';
                $htmlMessage .= '<ul>';

                foreach ($restrictionDetails as $type => $names) {
                    $htmlMessage .= '<li class="heading-cls"><span class="content-name">' . $type . ' (' . count($names) . '):</span>';
                    $htmlMessage .= '<ul class="sub-heading">';
                    foreach ($names as $name) {
                        $htmlMessage .= '<li >' . htmlspecialchars($name) . '</li>';
                    }
                    $htmlMessage .= '</ul></li>';
                }

                if ($training_schedule > 0) {
                    $htmlMessage .= '<li class="heading-cls"><span class="content-name"> Trainings : </span>';
                    $isOrAre = ($training_schedule == 1) ? 'is' : 'are';
                    $trainingWord = ($training_schedule == 1) ? 'training' : 'trainings';
                    $htmlMessage .= '<ul  class="sub-heading"><li> There ' . $isOrAre . ' <b>' . $training_schedule . '</b> ' . $trainingWord . ' assign to this user.</li>';
                }

                $htmlMessage .= '</ul></div></div>';
                $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> You can delete this user; however, please note that all the above enrollments will be permanently removed.</p></div></div>';
            } else {
                $htmlMessage = 'You want to remove this Learner? Once removed, it cannot be recovered.';
            }

            return response()->json([
                'is_deletable' => true,
                'message' => $htmlMessage
            ]);
        }
    }

    public function bulk_import(Request $request)
    {
        try {
            // Use Maatwebsite Excel to process the file
            $import = new UsersImport();
            Excel::import($import, $request->file('import_learners'));
            $summary = $import->getSummary();
            return response()->json([
                'success' => true,
                'message' => "<div class='import-output'>Out of {$summary['totalCount']} learner records, only {$summary['successfulCount']} were successfully imported. The rest were skipped due to issues such as missing fields, duplicate emails, or invalid group assignments.</div>",
                'skippedRows' => $summary['skippedRows']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => ' <span class="import-errors">An error occurred while processing the file.</span>',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function sendCredential($id)
    {
        $user = User::find($id);

        if (!$user) {
            Log::error('User not found with ID: ' . $id);
            return response()->json(['success' => false, 'message' => 'User not found']);
        }

        try {
            $plainPassword = Str::random(10);
            $user->password = Hash::make($plainPassword);
            $user->save();

            $data = [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ];

            $to = $user->email;
            $subject = getemailnotification(1)->email_subject ?? 'Default Subject';
            $htmlContent = view('emails.learner_registration', ['data' => $data])->render();

            if (getemailnotification(1)->email_status == 1) {
                $response = GeneralCronJob::dispatch($to, $subject, $htmlContent);
            } else {
                return response()->json(['success' => false, 'message' => 'Note: Email notifications are temporarily disabled.']);
            }

            if ($response) {
                Log::info("Credential email to: $to | Subject: $subject | Content: $htmlContent");
                return response()->json(['success' => true, 'message' => 'Credential sent successfully']);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to send credential email']);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error sending credential email. Please try again later.'
            ]);
        }
    }

    public function delete_user_progress($user_id, $course_id = null)
    {
        try {

            DB::transaction(function () use ($user_id, $course_id) {

                // Apply course_id filter if it exists
                $filter = function ($query) use ($user_id, $course_id) {
                    $query->where('user_id', $user_id);
                    if ($course_id !== null) {
                        $query->where('course_id', $course_id);
                    }
                };

                CourseEnrollment::where($filter)->update([
                    'progress' => 0,
                    'passing_score' => 0,
                    'quiz_score' => 0,
                    'status' => 1
                ]);

                $quiz_attempt_ids = QuizAttempt::where($filter)->pluck('id');
                QuizAttemptAnswer::whereIn('quiz_attempt_id', $quiz_attempt_ids)->delete();
                QuizAttempt::where($filter)->delete();

                $certificates = LearnerCertificate::where($filter)->get();

                foreach ($certificates as $certificate) {
                    $path = $certificate->certificate_path;
                    $filename = basename($path);
                    $file_path = storage_path("app/public/certificates/{$filename}");

                    if (file_exists($file_path)) {
                        @unlink($file_path);
                    }
                }
                LearnerCertificate::where($filter)->delete();
                CourseComplete::where($filter)->delete();
                ScormSession::where($filter)->delete();
            });

            return redirect()->back()->with('success', 'Learner Progress Deleted Successfully');
        } catch (Throwable $e) {

            return redirect()->back()->with('error', 'Failed to delete learner progress. Please try again.');
        }
    }

    public function learner_certificates(Request $request, $id)
    {
        $learner = User::withTrashed()->with(['parent_location', 'department'])->findOrFail($id);
        $data['learner'] = $learner->load('groups');
        $data['page_title'] = 'Learner Certificates';
        $data['courses'] =  Course::get();
        $data['progress'] = $this->learnerProgress((int) $id);

        $query = TaskTrainingCertificate::where('user_id', $id);
        $data['certificate_status'] = $learner->certificate_status;;

        $data['valid'] = (clone $query)->where('status', 1)->count();
        $data['expire_in_this_month'] = (clone $query)->where('status', 2)->count();
        $data['expire_in_next_month'] = (clone $query)->where('status', 3)->count();
        $data['expired'] = (clone $query)->where('status', 4)->count();
        $data['never_expired'] = (clone $query)->where('status', 5)->count();
        $data['expire_never'] = $data['valid'] + $data['never_expired'];
        $data['msha_form_setting'] = MshaFormSetting::first();
        $data['msha_checkbox_fields'] = MSHACheckboxField::forMshaTrainingType(null);
        $data['msha_training_types'] = MshaTrainingType::active()->get();
        // $data['tasks'] = TaskManagement::where('status', 1)->get();
        $data['tasks'] = TaskManagement::where('status', 1)
            ->whereNull('task_category_id') // parents
            ->with(['subLocations' => function ($q) {
                $q->where('is_parent', 0)->orWhereNULL('is_parent')->active();
            }])
            ->get();

        $data['instructors'] = User::role(['scheduling_admin', 'scheduling_manager', 'scheduling_clerk', 'admin'])
            ->where('id', '!=', 1)
            ->active()
            ->get();

        $data['locations'] = TrainingLocation::active()
            ->whereNull('primary_location_id')
            ->with(['subLocations' => function ($q) {
                $q->where('is_primary', 0)->active();
            }])
            ->get();

        $data['selected_room_id'] = null;
        $data['selected_instructor_ids'] = [];
        if ($request->filled('training_id')) {
            $schedule = TrainingSchedule::with('instructors:id')->find($request->training_id);
            if ($schedule) {
                $data['selected_room_id'] = $schedule->room_id;
                $data['selected_instructor_ids'] = $schedule->instructors->pluck('id')->toArray();
            }
        }

        $data['total'] =
            $data['expire_in_this_month']
            + $data['expire_in_next_month']
            + $data['expired']
            + $data['expire_never'];

        $data['total_valid'] = $data['total'] > 0
            ? round(($data['expire_never'] / $data['total']) * 100, 2)
            : 0;

        if ($request->ajax()) {
            $query = TaskTrainingCertificate::where('user_id', $id)
                ->with(['training.template', 'training.location.parentLocation'])
                ->where('status', '!=', 6)
                ->when($request->from_filter_expire && $request->to_filter_expire, function ($query) use ($request) {
                    $query->whereBetween('expiry_date', [$request->from_filter_expire, $request->to_filter_expire]);
                })
                ->when($request->filter_expire_type && $request->filter_expire_type !== 'all', function ($query) use ($request) {
                    $query->where('status', (int) $request->filter_expire_type);
                });

            return DataTables::of($query)
                ->addIndexColumn()
                // ->setRowClass(function ($row) {
                //     return match ((int) $row->status) {
                //         1 => 'table-greenbg',   /* valid(1) */
                //         2 => 'table-orangebg',  /* Expire in this month(2) */
                //         3 => 'table-yellowbg',  /* Expire in next month(3) */
                //         4 => 'table-redbg',     /* expired(4) */
                //         5 => 'table-greenbg',   /* Never Expire(5) */
                //         6 => 'table-graybg',    /* Archived(6) */
                //         default => 'profile-default-box',
                //     };
                // })
                ->addColumn('title', function ($row) {
                    $title = $row->title;
                    return $title;
                })
                ->addColumn('file_path', function ($row) {

                    $encryptedId = encrypt($row->id);
                    $url = route('specific-certificate.download', $encryptedId);
                    return '<a class="btn btn-success table-sm-btn greenbg" href="' . $url . '">
                                Download <i class="ti ti-download"></i>
                            </a>';
                })
                ->editColumn('status', function ($row) {
                    return match ((int) $row->status) {
                        1 => 'Valid',
                        2 => 'This Month',
                        3 => 'Next Month',
                        4 => 'Expired',
                        5 => 'Never',
                        6 => 'Archived',
                    };
                })
                ->editColumn('type', function ($row) {
                    return $row->typeBadge();
                })
                ->editColumn('issue_date', function ($row) {
                    return Carbon::parse($row->issue_date)->format('d M Y');
                })
                ->editColumn('expiry_date', function ($row) {
                    return $row->expiry_date ? Carbon::parse($row->expiry_date)->format('d M Y') : '-';
                })
                ->rawColumns(['file_path', 'DT_RowClass', 'status', 'type'])
                ->make(true);
        }
        return view('learner.certificates', $data);
    }

    public function archived_certificates(Request $request, $id)
    {
        if (!$request->ajax()) {
            return redirect()->route('learner.certificates', $id);
        }

        $learner = User::withTrashed()->with('parent_location')->findOrFail($id);
        $data['learner'] = $learner->load('groups');
        $data['page_title'] = 'Learner Certificates';

        $query = TaskTrainingCertificate::where('user_id', $id);
        $data['certificate_status'] = $learner->certificate_status;

        $data['valid'] = (clone $query)->where('status', 1)->count();
        $data['expire_in_this_month'] = (clone $query)->where('status', 2)->count();
        $data['expire_in_next_month'] = (clone $query)->where('status', 3)->count();
        $data['expired'] = (clone $query)->where('status', 4)->count();
        $data['never_expired'] = (clone $query)->where('status', 5)->count();
        $data['expire_never'] = $data['valid'] + $data['never_expired'];

        $data['total'] =
            $data['expire_in_this_month']
            + $data['expire_in_next_month']
            + $data['expired']
            + $data['expire_never'];

        $data['total_valid'] = $data['total'] > 0
            ? round(($data['expire_never'] / $data['total']) * 100, 2)
            : 0;

        if ($request->ajax()) {
            $query = TaskTrainingCertificate::where('user_id', $id)
                ->with(['training.template', 'training.location.parentLocation'])
                ->where('status', 6)
                ->when($request->from_filter_expire && $request->to_filter_expire, function ($query) use ($request) {
                    $query->whereBetween('expiry_date', [$request->from_filter_expire, $request->to_filter_expire]);
                });

            return DataTables::of($query)
                ->addIndexColumn()
                // ->setRowClass(function ($row) {
                //     return 'table-graybg';
                // })
                ->addColumn('title', function ($row) {
                    return $row->title;
                })
                ->addColumn('file_path', function ($row) {
                    $encryptedId = encrypt($row->id);
                    $url = route('specific-certificate.download', $encryptedId);
                    return '<a class="btn btn-success table-sm-btn greenbg" href="' . $url . '">
                                Download <i class="ti ti-download"></i>
                            </a>';
                })
                ->editColumn('status', function ($row) {
                    return 'Archived';
                })
                ->editColumn('type', function ($row) {
                    return $row->typeBadge();
                })
                ->editColumn('issue_date', function ($row) {
                    return Carbon::parse($row->issue_date)->format('d M Y');
                })
                ->editColumn('expiry_date', function ($row) {
                    return $row->expiry_date ? Carbon::parse($row->expiry_date)->format('d M Y') : '-';
                })
                ->rawColumns(['file_path', 'DT_RowClass', 'status', 'type'])
                ->make(true);
        }

        return view('learner.archived_certificates', $data);
    }

    public function learning_certificate(Request $request, $id)
    {
        if (!$request->ajax()) {
            return redirect()->route('learner.certificates', $id);
        }

        $learner = User::withTrashed()->findOrFail($id);
        $data['learner'] = $learner->load('groups');
        $data['page_title'] = 'Learner Certificates';
        $data['courses'] =  Course::get();
        $data['certificate_status'] = $learner->certificate_status;
        $data['progress'] = $this->learnerProgress($learner->id);


        if ($request->ajax()) {
            $query = LearnerCertificate::where('user_id', $id)
                ->when($request->from_filter_expire && $request->to_filter_expire, function ($query) use ($request) {
                    $query->whereBetween('expiry_date', [$request->from_filter_expire, $request->to_filter_expire]);
                })
                ->when($request->filter_expire_type && $request->filter_expire_type !== 'all', function ($query) use ($request) {
                    $query->where('status', (int) $request->filter_expire_type);
                });   //query();
            return DataTables::of($query)
                ->addIndexColumn()
                // ->setRowClass(function ($row) {
                //     return match ((int) $row->status) {
                //         1 => 'table-greenbg',   /* valid(1) */
                //         2 => 'table-orangebg',  /* Expire in this month(2) */
                //         3 => 'table-yellowbg',  /* Expire in next month(3) */
                //         4 => 'table-redbg',     /* expired(4) */
                //         5 => 'table-greenbg',   /* Never Expire(5) */
                //         default => 'profile-default-box',
                //     };
                // })
                ->editColumn('date', function ($row) {
                    return $row->created_at->format('d M Y');
                })
                ->editColumn('course_id', function ($row) {
                    return $row->course->title ?? '-';
                })
                ->editColumn('learning_path_id', function ($row) {
                    return $row->learning_path->title ?? '-';
                })
                ->editColumn('certificate_path_display', function ($row) {
                    return $row->certificate_path ?? '-';
                })
                ->editColumn('status', function ($row) {
                    return match ((int) $row->status) {
                        1 => 'Valid',
                        2 => 'This Month',
                        3 => 'Next Month',
                        4 => 'Expired',
                        5 => 'Never',
                        0 => '-',
                        /* default => 'Pending', */
                    };
                })
                ->editColumn('expiry_date', function ($row) {
                    return $row->expiry_date ? Carbon::parse($row->expiry_date)->format('d M Y') : '-';
                })
                ->editColumn('certificate_path', function ($row) {
                    if (!$row->certificate_path) {
                        return '-';
                    }
                    $encryptedId = encrypt($row->id);
                    $type = $row->course_id > 0 ?  'course' : 'learning_path';
                    $download_btn = '<a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="' . route('certi.download', ['id' => $encryptedId]) . '" download>Download<i class="ti ti-download"></i></a>';
                    $regenerate_btn = '';
                    if (auth()->user()->hasRole('super_admin')) {
                        $regenerate_btn .= '<a data-id="' . $encryptedId . '" data-type="' . $type . '" class="btn btn-outline-warning btn-sm table-sm-btn bluebg sendcertificate"
                               data-bs-toggle="tooltip" data-html="true" data-bs-placement="top" title="Regenerate the certificate and resend it to the learner">Regenerate</a>';
                    }
                    return $download_btn . $regenerate_btn;
                })
                ->rawColumns(['action', 'certificate_path', 'status'])
                ->make(true);
        }

        return view('learner.learning_certificate', $data);
    }

    public function learner_view_documents($id)
    {
        return redirect()->route('learners.show', $id);

        $data['page_title'] = 'Learner Documents';
        $data['learner'] = User::where('id', $id)->withTrashed()->first();
        $data['certificate_status'] = $data['learner']->certificate_status;
        $data['progress'] = $this->learnerProgress((int) $id);
        $resourceIds = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", $data['learner']->learner_type)->where('status', 1)->pluck('id')->toArray();
        $data['count'] = ResourceDocumentLearner::select('id')->where('user_id', $data['learner']->id)->whereIn('resource_document_id', $resourceIds);
        $data['read'] = (clone $data['count'])->where('status', 1)->count();
        $data['acknowledge'] = (clone $data['count'])->where('status', 2)->count();
        $data['total_documents'] = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", $data['learner']->learner_type)->where('status', 1)->count();
        $data['unread'] = $data['total_documents'] - ($data['read'] + $data['acknowledge']);
        $data['percentage'] = ($data['total_documents'] != 0 && $data['total_documents'] != null && $data['total_documents'] != '') ? number_format(($data['acknowledge'] * 100) / $data['total_documents'], 2) : 0;
        $data['user'] = User::select('id');
        // $data['total_employees'] = (clone $data['user'])->where('learner_type', 1)->count();
        // $data['total_contractors'] = (clone $data['user'])->where('learner_type', 0)->count();

        $data['categories'] = ResourceCategory::where('status', 1)->get();
        $data['documents'] = ResourceDocument::select('id', 'resource_category_id', 'learner_type', 'doc_title', 'user_id', 'status', 'published_at')->with([
            'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type',
            'category:id,category',
            'singleDocumentSingleLearner' => function ($query) use ($data) {
                $query->select(['id', 'resource_document_id', 'status', 'signature'])->where('user_id', $data['learner']->id);
            },
        ])
            ->withCount([
                'singleDocAcknowledgeContractors',
                'singleDocAcknowledgeEmployees'
            ])
            ->where(function ($query) use ($data) {
                if ($data['learner']->learner_type == 1) {
                    $query->whereRaw("FIND_IN_SET(1, learner_type)");
                } elseif ($data['learner']->learner_type == 2) {
                    $query->whereRaw("FIND_IN_SET(2, learner_type)");
                } elseif ($data['learner']->learner_type == 3) {
                    $query->whereRaw("FIND_IN_SET(3, learner_type)");
                } else {
                    $query->whereRaw("FIND_IN_SET(0, learner_type)");
                }
            })
            ->when(request('search'), function ($query) {
                return $query->where('doc_title', 'like', '%' . request('search') . '%');
            })
            ->when(request()->has('category_search'), function ($query) {
                if (request('category_search') == 'all') {
                    return;
                }
                return $query->where('resource_category_id', request('category_search'));
            })
            ->when(request()->has('document_status_search'), function ($query) use ($data) {
                /* Document Status of particular learner Filter like unread or read or acknowledged or all like read & unread, read & acknowledged, etc... */
                $status_filters = request('document_status_search');
                $status_filters_array = explode(',', $status_filters);
                $hasStatus0 = in_array('0', $status_filters_array);
                $hasStatus1 = in_array('1', $status_filters_array);
                $hasStatus2 = in_array('2', $status_filters_array);
                // Condition 1: If "0" is selected, find documents NOT in ResourceDocumentLearner
                if ($hasStatus0) {
                    $query->whereDoesntHave('singleDocumentSingleLearner', function ($subQ) use ($data) {
                        $subQ->where('user_id', $data['learner']->id);
                    })->where('status', 1);
                }

                // Condition 2: If "1" is selected, find documents where learner has status = 1 (read)
                if ($hasStatus1) {
                    if ($hasStatus0) {
                        $query->orWhereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
                            $subQ->where('user_id', $data['learner']->id)->where('status', 1);
                        });
                    } else {
                        $query->whereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
                            $subQ->where('user_id', $data['learner']->id)->where('status', 1);
                        });
                    }
                }

                // Condition 3: If "2" is selected, find documents where learner has status = 2 (acknowledged)
                if ($hasStatus2) {
                    if ($hasStatus0 || $hasStatus1) {
                        $query->orWhereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
                            $subQ->where('user_id', $data['learner']->id)->where('status', 2);
                        });
                    } else {
                        $query->whereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
                            $subQ->where('user_id', $data['learner']->id)->where('status', 2);
                        });
                    }
                }
            })
            ->where(function ($query) use ($data) {
                /* Either document status 1 or document learner status is acknowledged or read */
                $query->where('status', [1])->orWhereHas('singleDocumentSingleLearner', function ($q) use ($data) {
                    $q->where('user_id', $data['learner']->id)->where('status', 2);
                })
                    ->orWhereHas('singleDocumentSingleLearner', function ($q) use ($data) {
                        $q->where('user_id', $data['learner']->id)->where('status', 1);
                    });
            })
            ->orderBy('id', 'desc')
            ->paginate(12);
        return view('learner.documents', $data);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array',
            'ids.*'  => 'integer|exists:users,id',
            'status' => 'required|in:0,1',
        ]);

        User::whereIn('id', $request->ids)->update(['status' => $request->status]);

        return response()->json(['message' => 'Learner statuses updated successfully.']);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:users,id',
        ]);

        $deleted = 0;
        $softDeleted = 0;

        try {
            DB::beginTransaction();

            foreach ($request->ids as $id) {
                $learner = User::find($id);
                if (!$learner) continue;

                // $hasActivity = ScormSession::where('user_id', $id)->exists();

                $existingImagePath = $learner->profile_path;
                if ($existingImagePath) {
                    unlinkFile(basename($existingImagePath), 'learner-avatars');
                }
                GroupUser::where('user_id', $id)->forceDelete();
                CourseEnrollment::where('user_id', $id)->forceDelete();
                LearningPathEnrollment::where('user_id', $id)->forceDelete();
                CategoryConnection::where('ref_id', $id)->where('ref_type', 3)->forceDelete();
                TrainingScheduleLearner::where('user_id', $id)->forceDelete();
                ResourceDocumentLearner::where('user_id', $id)->forceDelete();
                LearnerCertificate::where('user_id', $id)->forceDelete();
                MSHAForms::where('user_id', $id)->forceDelete();
                QuizAttempt::where('user_id', $id)->forceDelete();
                ScheduleInstructor::where('instructor_id', $id)->forceDelete();
                TaskTrainingCertificate::where('user_id', $id)->forceDelete();
                UserDeactiveHistory::where('user_id', $id)->forceDelete();
                UserNotification::where('created_for', $id)->forceDelete();
                $learner->forceDelete();
                $deleted++;
            }

            DB::commit();

            $msg = [];
            if ($deleted)     $msg[] = "{$deleted} learner(s) permanently deleted.";
            if ($softDeleted) $msg[] = "{$softDeleted} learner(s) with activity have been deactivated (soft deleted).";

            return response()->json(['message' => implode(' ', $msg)]);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to delete learners. Please try again.'], 500);
        }
    }

    /**
     * Enrollment counts plus SCORM time as two queries.
     * A subquery in the same SELECT aborts MariaDB 10.4 on Windows (XAMPP).
     */
    private function learnerProgress(int $userId)
    {
        $enrollments = CourseEnrollment::where('user_id', $userId);

        return (object) [
            'completed' => (clone $enrollments)->where('status', 3)->count(),
            'in_progress' => (clone $enrollments)->where('status', 2)->count(),
            'not_started' => (clone $enrollments)->where('status', 1)->count(),
            'total_scorm_time' => (int) ScormSession::where('user_id', $userId)->sum('session_time'),
        ];
    }

    public function moveToAdmin(Request $request, $id, UserRoleConversionService $conversionService)
    {
        abort_unless(auth()->user()->hasRole('super_admin'), 403);

        try {
            $user = User::findOrFail($id);
            $role = (string) $request->input('role', '');
            $groups = $request->input('groups', []);
            if (!is_array($groups)) {
                $groups = $groups !== null && $groups !== '' ? [$groups] : [];
            }

            $message = $conversionService->moveToAdmin($user, auth()->user(), $role, $groups);

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Failed to move user. Please try again.'], 500);
        }
    }
}
