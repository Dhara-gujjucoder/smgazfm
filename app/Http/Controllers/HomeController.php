<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Company;
use App\Models\Course;
use App\Models\CourseComplete;
use App\Models\CourseEnrollment;
use App\Models\CourseForContractor;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\LearnerCertificate;
use App\Models\LearningPath;
use App\Models\LearningPathEnrollment;
use App\Models\ScheduleInstructor;
use App\Models\ScheduleTemplate;
use App\Models\ScormSession;
use App\Models\TaskTrainingCertificate;
use App\Models\User;
use App\Models\UserNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Storage;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;
use Yajra\DataTables\DataTables;

class HomeController extends Controller
{

    public function sendTestEmail()
    {

        $data = [
            'name' => 'John Doe',
            'message' => 'This is a test email.'
        ];
        try {
            $data["mail_message"] = "Hello!";
            $htmlContent = view('mail', $data)->render();

            app(SendGridService::class)->sendEmail('dharaj.gc@gmail.com', 'TEST', $htmlContent);

            return 'Test email sent successfully!';
        } catch (\Exception $e) {
            dd($e);
            return 'Failed to send test email: ' . $e->getMessage();
        }
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('dashboard');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function admin_index(Request $request)
    {
      

       
         $data['page_title'] = 'Good Morning, ' . Auth::user()->name;
         $data['page_desc'] = 'Welcome to your dashboard. Here you can manage your courses, learners, and track progress.';
        $data['learner'] = Auth::user();
        $groups = Group::whereIn('id', Auth::user()->group_managers->pluck('id'))->with('categories')->get();
        $category_ids = $groups->pluck('categories')->flatten()->pluck('id')->unique()->toArray();
        $data['courses_count'] = Course::when(auth()->user()->hasRole('manager'), function ($q) use ($category_ids) {
            $q->whereHas('categories', function ($q) use ($category_ids) {
                $q->whereIn('category_id', $category_ids);
            });
        })->where('publish', 1)->count();
        $data['learner_count'] = User::role('learner')->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->where(function ($sub) {
                $sub->whereHas('groups', function ($g) {
                    $g->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
                })->orWhere('learner_type', 0);
            });
        }) // Ensures the user is enrolled in at least one course
            ->where('status', 1)->count();
        $data['completed_courses_count'] = CourseComplete::groupBy('user_id')->count();
        $data['learning_path_count'] = LearningPath::whereHas('learners')->where('publish_status', 1) // Ensures the user is enrolled in at least one course
            ->count();

        // $data['hours_spent'] = convertSecondsToHour(ScormSession::sum('session_time'));
        $data['group_count'] = Group::active()->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereIn('id', Auth::user()->group_managers->pluck('id'));
        })->count();

        // Check if the request is an AJAX call
        if ($request->ajax()) {

            // Get the table ID from the request
            $tableId = $request->input('table_id');

            // Route the request to the appropriate handling function based on table ID
            if ($tableId == 'recent_completed_courses') {
                return $this->handleCompletedCourseTable($request);
            }
            if ($tableId == 'recent_enrolls') {
                return $this->handleRecentEnrollTable($request);
            }

            if ($tableId == 'recent_activity') {
                return $this->handleRecentActivityTable($request);
            }
        }
        return view('admin.admin-dashboard', $data);
    }

    /**
     * Handle the AJAX request for the subscription table.
     *
     * This method retrieves and filters company subscriptions based on the request parameters.
     * It constructs a query to fetch relevant companies and their subscription details,
     * then formats the data for a DataTable response.
     *
     * @param \Illuminate\Http\Request $request The request instance containing filters.
     * @param array $staff_company_id Company IDs associated with the authenticated user.
     *
     * @return \Illuminate\Http\JsonResponse JSON response with formatted subscription data.
     */
    public function handleCompletedCourseTable($request)
    {
        $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))->pluck('user_id')->toArray();
        $data = CourseComplete::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })->with([
            'user',
            'session',
            'course'
        ])
            ->take(10);
        $totalRecords = $data->count();

        return DataTables::of($data)

            ->editColumn('user.name', function ($row) {
                return "<div class='brand-div'>
                            <div class='brand-icon'><img src=" . getProfileImage($row->user->profile_path, $row->user->name) . " alt=''></div>
                            <div class='brand-info table-hed-title'>
                                <h6><a href=" . route('learners.show', $row->user->id) . "  class='text-link-unline'>" . htmlspecialchars($row->user->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                            </div>
                        </div>";
            })
            ->addColumn('course', function ($query) {
                return "<a class='text-link-unline' href=\"" . route('course.show', $query->course_id) . "\">" . $query->course->title . "</a>";
                // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
            })
            ->editColumn('duration', function ($row) {
                return $row->session ? convertSecondsToHuman($row->session->session_time) : '';
            })
            ->editColumn('quiz', function ($row) {
                return $row->session->quiz ?? '';
            })

            ->rawColumns(['action', 'user.name', 'course', 'quiz'])
            ->with(['totalRecords' => $totalRecords])
            ->make(true);
    }

    public function handleRecentEnrollTable($request)
    {
        $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))->pluck('user_id')->toArray();
        $data = CourseEnrollment::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })->with([
            'user',
            'course'
        ])
            ->take(10);
        $totalRecords = $data->count();

        return DataTables::of($data)
            ->addIndexColumn()

            ->editColumn('user.name', function ($row) {
                if ($row->user) {

                    return "<div class='brand-div'>
                                <div class='brand-icon'><img src=" . getProfileImage($row->user->profile_path, $row->user->name) . " alt=''></div>
                                <div class='brand-info table-hed-title'>
                                    <h6><a href=" . route('learners.show', $row->user->id) . "  class='text-link-unline'>" . htmlspecialchars($row->user->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                                </div>
                            </div>";
                } else {
                    return '';
                }
            })
            ->editColumn('course_id', function ($query) {
                if ($query->course) {

                    return "<a class='text-link-unline' href=\"" . route('course.show', $query->course_id) . "\">" . $query->course->title ?? '' . "</a>";
                } else {
                    return '';
                }
                // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at?->format('d M Y');
            })
            ->rawColumns(['action', 'user.name', 'quiz', 'course_id'])
            ->with(['totalRecords' => $totalRecords])
            ->make(true);
    }

    public function handleRecentActivityTable($request)
    {

        $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))->pluck('user_id')->toArray();
        $data = ScormSession::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })->with(['course', 'user', 'quiz_attempts'])->take(10);

        return DataTables::of($data)
            ->addIndexColumn()

            ->addColumn('user.name', function ($query) {
                return "<div class='brand-div'>
                            <div class='brand-icon'><img src=" . getProfileImage($query->user?->profile_path, $query->user?->name) . " alt=''></div>
                            <div class='brand-info table-hed-title'>
                                <h6><a href=" . route('learners.show', $query->user->id) . "  class='text-link-unline'>" . htmlspecialchars($query->user->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                            </div>
                        </div>";
            })

            ->editColumn('course.title', function ($query) {
                return "<a class='text-link-unline' href=\"" . route('course.show', $query->course_id) . "\">" . $query->course->title . "</a>";
                // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
            })
            ->orderColumn('user.name', function ($query, $direction) {
                $query->select('scorm_sessions.*') // Ensure scorm_sessions.id remains correct
                    ->join('users', 'scorm_sessions.user_id', '=', 'users.id')
                    ->orderBy('users.name', $direction);
            })
            ->editColumn('completion', function ($query) {
                return $query->statusBadge();
            })
            ->addColumn('completion_status', function ($query) {
                return $query->status_display;
            })
            ->addColumn('lesson', function ($query) {
                return $query->course->lesson ?? '';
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

            ->rawColumns(['completion', 'user.name', 'quiz', 'course.title'])
            ->make(true);
    }

    public function loadTaskTrainingCertificates(Request $request)
    {
        $templateId = $request->template_id;
        $trainingId = $request->training_id;
        $offset     = (int) $request->offset;
        $limit      = 5;

        $query = TaskTrainingCertificate::with('user')
            ->where('template_id', $templateId)
            ->where('training_id', $trainingId)
            ->whereIn('status', [2, 3, 4]) //2 => expire in this month, 3 => expire in next month, 4 => expired
            ->orderBy('issue_date', 'desc');

        $total = $query->count();

        $rows = $query->skip($offset)->take($limit)->get();

        $html = '';
        foreach ($rows as $row) {
            $learnerName = $row->user?->name ?? '-';
            $rowClass = match ((int) $row->status) {
                1, 5 => 'table-greenbg',
                2 => 'table-orangebg',
                3 => 'table-yellowbg',
                4 => 'table-redbg',
                default => '',
            };

            $encryptedId = encrypt($row->id);
            $url = route('specific-certificate.download', $encryptedId);

            $html .= "
            <tr class='{$rowClass}'>
                <td>{$learnerName}</td>
                <td>{$row->typeBadge()}</td>
                <td>" . \Carbon\Carbon::parse($row->issue_date)->format('d M Y') . "</td>
                <td>" . ($row->expiry_date
                ? \Carbon\Carbon::parse($row->expiry_date)->format('d M Y')
                : '-') . "</td>
                <td>{$row->status_text}</td>
                <td>
                    <a class='btn btn-success table-sm-btn greenbg'
                    href='" . $url . "' download>
                    Download <i class='ti ti-download'></i>
                    </a>
                </td>
            </tr>";
        }
        return response()->json([
            'html' => $html,
            'count' => $total,
            'loaded' => $offset + $rows->count()
        ]);
    }


    public function LoadTrainingCertificates()
    { // datatable data load


    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function learner_index()
    {
        $user = User::where('id', auth()->user()->id)->get()->first();
        if (request()->is('learner/courses*')) {
            $data['page_title'] = 'Courses';
        } else {
            $data['page_title'] = 'Learner Dashboard';
        }
        $data['learner'] = $user;
        $data['favorites'] = $user->favorites()->pluck('course_id')->toArray();
        $data['task_training_certificates'] = TaskTrainingCertificate::where('training_id', null)->whereIn('status', [2, 3, 4])->get();

        // $data['course_count'] = CourseEnrollment::whereNull('learning_path_id')->where('user_id', auth()->id())->
        //     where('status', 3)->count();
        // $data['learning_path_count'] = LearningPathEnrollment::where('learning_path_id', '>', 0)->where('user_id', auth()->id())->where('status', 3)
        //     ->count();
        // dd("Count: ". $data['course_count'] + $data['learning_path_count']);

        $data['certificate_count'] = LearnerCertificate::where('user_id', auth()->id())
            ->where(function ($query) {
                $query->whereHas('course_enrollments', function ($q) {
                    $q->whereNull('learning_path_id')->whereNull('deleted_at');
                })
                    ->orWhereHas('learning_path_enrollments', function ($q) {
                        $q->whereNull('deleted_at');
                    });
            })
            ->count();
        // dd($data['certificate_count']);
        $trainingIds = ScheduleInstructor::where('instructor_id', auth()->user()->id)->get()->pluck('training_id')->unique()->toArray();
        $data['schedule_templates'] = ScheduleTemplate::whereHas('certificates', function ($query) {
            $query->whereIn('status', [2, 3, 4]); // Filter templates by valid certificate status
            })
            ->with(['trainings' => function ($query)  use ($trainingIds) {
                $query->whereIn('id', $trainingIds)->whereHas('certificates', function ($q) {
                    $q->whereIn('status', [2, 3, 4]);
                    });
                    }])
            ->withCount(['certificates as total_records_count' => function ($query) use ($trainingIds) {
                $query->whereIn('training_id', $trainingIds)->whereIn('status', [2, 3, 4]);
                }])
                ->get();
        // dd($trainingtemplateIds);
        $data['grand_total_certificates'] = $data['schedule_templates']->sum('total_records_count');
        $data['categories'] = Category::orderBy('title')->get();

        if (auth()->user()->hasRole('learner') && auth()->user()->learner_type == 0) {
            $courses_for_contractors = CourseForContractor::pluck('course_id')->toArray();
            $data['courses'] = Course::whereIn('id', $courses_for_contractors)
                ->where('publish', 1)->get()
                ->sortByDesc(fn ($course) => $course->user_course_enrollment ? 1 : 0)
                ->values();

            return view('learner.contractor-courses', $data);
        } else {
            return view('learner.learner-dashboard', $data);
        }
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function courses()
    {
    
        $user = User::where('id', auth()->user()->id)->get()->first();
        if (request()->is('learner/courses*')) {
            $data['page_title'] = 'Courses';
        } else {
            $data['page_title'] = 'Learner Dashboard';
        }
        $data['learner'] = $user;
        $data['favorites'] = $user->favorites()->pluck('course_id')->toArray();
        $data['categories'] = Category::orderBy('title')->get();

        if (auth()->user()->hasRole('learner') && auth()->user()->learner_type == 0) {
            $courses_for_contractors = CourseForContractor::pluck('course_id')->toArray();
            $data['courses'] = Course::whereIn('id', $courses_for_contractors)
                ->where('publish', 1)->get()
                ->sortByDesc(fn ($course) => $course->user_course_enrollment ? 1 : 0)
                ->values();
        }

        return view('learner.courses', $data);
    }



    public function toggleFavorite(Request $request)
    {
        $user = auth()->user();
        if ($request->type == "learning_path") {
            $learning_path_id = $request->learning_path_id;
            $courseId = $request->course_id;
            $type = 2;
        } else {
            $learning_path_id = $request->learning_path_id;
            $courseId = $request->course_id;
            $type = 1;
        }

        $exists = $user->favorites()
            ->where('course_id', $courseId)
            ->where('learning_path_id', $learning_path_id)
            ->where('learner_id', $user->id)
            ->where('type', $type)
            ->exists();

        if ($exists) {
            $user->favorites()
                ->where('course_id', $courseId)
                ->where('learning_path_id', $learning_path_id)
                ->where('learner_id', $user->id)
                ->where('type', $type)
                ->delete();

            return response()->json(['status' => 'removed']);
        } else {
            $user->favorites()->create([
                'course_id' => $courseId,
                'learning_path_id' => $learning_path_id,
                'learner_id' => $user->id,
                'type' => $type,

            ]);

            return response()->json(['status' => 'added']);
        }
    }

    public function import_companies()
    {
        // Get unique company names from users table
        $companies = User::whereNotNull('company')
            ->where('company', '!=', '')
            ->distinct()
            ->pluck('company');

        // Insert into companies table
        foreach ($companies as $name) {
            Company::firstOrCreate(['name' => $name]);
        }


        foreach ($companies as $name) {
            $company = Company::firstOrCreate(['name' => $name]);

            User::where('company', $name)->update([
                'company_id' => $company->id
            ]);
        }
    }
    // public function mylearning(Request $request)
    // {

    //     $with_learning_path = $request->with_learning_path ?? 0; // course or learning_path

    //     $user = User::where('id', auth()->user()->id)->get()->first();
    //     $data['my_courses'] = $user->courses;
    //     $data['my_learning_path'] = $user->learning_paths;
    //     $data['with_learning_path'] = $with_learning_path;
    //     $data['learner'] = auth()->user();
    //     $data['favorites'] = auth()->user()->favorites()->pluck('course_id')->toArray();
    //     $data['learning_path_favorites'] = auth()->user()->favorites()->where('type', 2)->pluck('learning_path_id')->toArray();
    //     return view('learner.my-learning-courses', $data);
    // }
    public function mylearning(Request $request)
    {
        $with_learning_path = $request->with_learning_path ?? 0; // course or learning_path
        $status = $request->input('status'); // get status from request
        $category_id = $request->input('category_id'); // get category from request
        $search = trim((string) $request->input('search', ''));
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 6); //Currently 1 item per page

        $user = User::where('id', auth()->user()->id)->first();
        // $courses = $user->courses()->get(); // Exclude learning paths
        // $learning_paths = $user->learning_paths()->get();

        // based on publish status
        $courses = $user->courses->where('publish', 1)->map(function ($course) {
            $course->type = 'course';
            return $course;
        });

        if ($this->isContractorLearner($user)) {
            $courses = $courses->filter(fn ($course) => !$course->is_public);
        }


        $courses_for_contractors = CourseForContractor::pluck('course_id')->toArray();

        $contractorCourses = Course::whereIn('id', $courses_for_contractors)
            ->where('publish', 1)
            ->get();

        //  Keep only courses WITHOUT enrollment
        $contractorCourses = $contractorCourses->filter(function ($course) use ($user) {
            return !$course->user_course_enrollment;
            // OR if relation needs user check:
            // return !$course->user_course_enrollment()->where('user_id', $user->id)->exists();
        });

        //  Keep only courses WITHOUT enrollment
        $contractorCourses = $contractorCourses->map(function ($path) {
            $path->type = 'course';
            return $path;
        });

        $publicCourses = $this->getUnenrolledPublicCoursesForLearner($user);

        //  Merge — enrolled courses first, non-enrolled (self-enroll) last
        $courses = $courses
            ->merge($contractorCourses)
            ->merge($publicCourses)
            ->unique('id')
            ->sortByDesc(fn ($course) => $course->user_course_enrollment ? 1 : 0)
            ->values();


        // based on publish status
        $learning_paths = $user->learning_paths->where('publish_status', 1)->map(function ($path) {
            $path->type = 'learning_path';
            return $path;
        });

        $combined = $courses->concat($learning_paths)->sortByDesc(function ($item) {
            return $item->pivot?->created_at ? $item->pivot->created_at : $item->created_at;
        })
            ->values();

        if ($category_id) {
            $combined = $combined->filter(function ($item) use ($category_id) {
                return $item->categories->contains('id', $category_id);
            })->values();
        }

        if ($search !== '') {
            $combined = $combined->filter(function ($item) use ($search) {
                return stripos($item->title ?? '', $search) !== false;
            })->values();
        }

        /* Filter by enrollment if provided (learning paths in this list are always enrolled) */
        $enrollment = $request->input('enrollment');
        if (in_array($enrollment, ['enrolled', 'not_enrolled'])) {
            $combined = $combined->filter(function ($item) use ($enrollment) {
                $isEnrolled = $item->type === 'learning_path'
                    ? true
                    : (bool) $item->user_course_enrollment;

                return $enrollment === 'enrolled' ? $isEnrolled : ! $isEnrolled;
            })->values();
        }

        $pagedCourses = $combined->forPage($page, $perPage)->values();

        $data['my_courses'] = $pagedCourses;

        // $pagedLearningPaths = $user->learning_paths->forPage($page, 6);
        // $data['my_learning_path'] = $pagedLearningPaths;
        $data['with_learning_path'] = $with_learning_path;
        $data['learner'] = $user;
        $data['favorites'] = $user->favorites()->pluck('course_id')->toArray();
        $data['learning_path_favorites'] = $user->favorites()->where('type', 2)->pluck('learning_path_id')->toArray();

        return view('learner.my-learning-courses', $data);
    }

    //seperate function for mylearningcourses
    public function mylearningcourses(Request $request)
    {
        $with_learning_path = $request->with_learning_path ?? 0; // course or learning_path
        $status = $request->input('status'); // get status from request
        $category_id = $request->input('category_id'); // get category from request
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 6); //Currently 1 item per page

        $user = User::where('id', auth()->user()->id)->first();
        $courses = $user->courses->where('publish', 1);

        if ($this->isContractorLearner($user)) {
            $courses = $courses->filter(fn ($course) => !$course->is_public);
        }


        $courses_for_contractors = CourseForContractor::pluck('course_id')->toArray();

        $contractorCourses = Course::whereIn('id', $courses_for_contractors)
            ->where('publish', 1)
            ->get();

        //  Keep only courses WITHOUT enrollment
        $contractorCourses = $contractorCourses->filter(function ($course) use ($user) {
            return !$course->user_course_enrollment;
            // OR if relation needs user check:
            // return !$course->user_course_enrollment()->where('user_id', $user->id)->exists();
        });

        $publicCourses = $this->getUnenrolledPublicCoursesForLearner($user);

        //  Merge — enrolled courses first, non-enrolled (self-enroll) last
        $courses = $courses
            ->merge($contractorCourses)
            ->merge($publicCourses)
            ->unique('id')
            ->sortByDesc(fn ($course) => $course->user_course_enrollment ? 1 : 0)
            ->values();

        // $courses_for_contractors = CourseForContractor::pluck('course_id')->toArray();
        // // append courses to learner all contrator courses if is published
        // $data['contractor_courses'] = Course::whereIn('id', $courses_for_contractors)->where('publish', 1)->get();

        // $courses = $courses->merge($data['contractor_courses'])->unique('id');
        //    dd(  $courses);
        // Filter courses based on status if provided
        if ($status) {
            $courses = $courses->filter(function ($course) use ($status) {
                $enrollment = $course->user_course_enrollment ?? null;
                if (!$enrollment) return false;
                if ($status == 'not_started') {
                    return $enrollment->status == 1;
                } elseif ($status == 'in_progress') {
                    return $enrollment->status == 2;
                } elseif ($status == 'completed') {
                    return $enrollment->status == 3;
                }
                return true;
            });
        }

        // Filter courses based on category if provided
        if ($category_id) {
            $courses = $courses->filter(function ($course) use ($category_id) {
                return $course->categories->contains('id', $category_id);
            });
        }

        // Filter courses by title keyword if provided
        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $courses = $courses->filter(function ($course) use ($search) {
                return stripos($course->title ?? '', $search) !== false;
            });
        }

        // Filter courses by enrollment if provided
        $enrollment = $request->input('enrollment');
        if (in_array($enrollment, ['enrolled', 'not_enrolled'])) {
            $courses = $courses->filter(function ($course) use ($enrollment) {
                $isEnrolled = (bool) $course->user_course_enrollment;

                return $enrollment === 'enrolled' ? $isEnrolled : ! $isEnrolled;
            });
        }

        $pagedCourses = $courses->forPage($page, $perPage);

        $data['my_courses'] = $pagedCourses;

        $pagedLearningPaths = $user->learning_paths->forPage($page, $perPage);
        $data['my_learning_path'] = $pagedLearningPaths;
        $data['with_learning_path'] = $with_learning_path;
        $data['learner'] = $user;
        $data['favorites'] = $user->favorites()->pluck('course_id')->toArray();
        $data['learning_path_favorites'] = $user->favorites()->where('type', 2)->pluck('learning_path_id')->toArray();

        return view('learner.my-learning-courses-section', $data);
    }

    public function loadFavorites(Request $request)
    {
        $with_learning_path = $request->boolean('with_learning_path', false);
        $category_id = $request->input('category_id');
        $search = trim((string) $request->input('search', ''));
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 6); // 6 item per page

        $user = User::where('id', auth()->user()->id)->get()->first();
        // based on publish status
        $courses = $user->favoriteCourses->where('publish', 1)->map(function ($course) {
            $course->type = 'course';
            $course->enrolled_at = $course->user_course_enrollment?->created_at;
            return $course;
        });

        // based on publish status
        $learning_paths = $user->favoriteLearningPaths->where('publish_status', 1)->map(function ($path) {
            $path->type = 'learning_path';
            $path->enrolled_at = $path->user_learning_path_enrollment?->created_at;
            return $path;
        });

        $combined = $courses->concat($learning_paths)->sortByDesc(function ($item) {
            return $item->enrolled_at;
        })
            ->values();

        if ($category_id) {
            $combined = $combined->filter(function ($item) use ($category_id) {
                return $item->categories->contains('id', $category_id);
            })->values();
        }

        if ($search !== '') {
            $combined = $combined->filter(function ($item) use ($search) {
                return stripos($item->title ?? '', $search) !== false;
            })->values();
        }

        /* Favorites are enrolled by definition; honor the enrollment filter for consistency */
        if ($request->input('enrollment') === 'not_enrolled') {
            $combined = collect();
        }

        $favorites = $combined->forPage($page, $perPage)->values();


        // $favorites =  $user->favoriteCourses()->get()->forPage($page, $perPage);
        $favorite_learning_paths =  $user->favoriteLearningPaths()->where('publish_status', 1)->get()->forPage($page, $perPage);
        return view('learner.favorite-courses', compact('favorites', 'favorite_learning_paths', 'with_learning_path'));
    }

    public function typeloadFavorites(Request $request)
    {
        $type = $request->type; // 'course' or 'learning_path'
        $status = $request->input('status'); // get status from request
        $category_id = $request->input('category_id'); // get category from request
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 6); // 6 item per page

        $user = User::find(auth()->id());
        $favorites = [];
        $favorite_learning_paths = [];

        if ($type == 'course') {
            // based on publish status
            $favorites = $user->favoriteCourses->sortByDesc(function ($item) {
                return $item->user_course_enrollment?->created_at;
            })->where('publish', 1);


            // if ($type == 'course') {
            //       $courses = $user->favoriteCourses->map(function ($course) {
            //     $course->type = 'course';
            //      $course->enrolled_at = $course->user_course_enrollment->created_at;
            //     return $course;
            // });

            // $favorites = $user->favoriteCourses()->get();

            // Filter favorites by status if provided
            if ($status) {
                $favorites = $favorites->filter(function ($course) use ($status) {
                    $enrollment = $course->user_course_enrollment;
                    if (!$enrollment) return false;
                    if ($status == 'not_started') {
                        return $enrollment->status == 1;
                    } elseif ($status == 'in_progress') {
                        return $enrollment->status == 2;
                    } elseif ($status == 'completed') {
                        return $enrollment->status == 3;
                    }
                    return true;
                });
            }
            // Filter favorites by category if provided
            if ($category_id) {
                $favorites = $favorites->filter(function ($course) use ($category_id) {
                    return $course->categories->contains('id', $category_id);
                });
            }
            // Filter favorites by title keyword if provided
            $search = trim((string) $request->input('search', ''));
            if ($search !== '') {
                $favorites = $favorites->filter(function ($course) use ($search) {
                    return stripos($course->title ?? '', $search) !== false;
                });
            }
            /* Favorites are enrolled by definition; honor the enrollment filter for consistency */
            if ($request->input('enrollment') === 'not_enrolled') {
                $favorites = collect();
            }
            // Apply pagination after filtering
            $favorites = $favorites->forPage($page, $perPage);
        } elseif ($type == 'learning_path') {
            // based on publish status
            $favorite_learning_paths = $user->favoriteLearningPaths->sortByDesc(function ($item) {
                return $item->user_learning_path_enrollment?->created_at;
            })->where('publish_status', 1);

            // $favorite_learning_paths = $user->favoriteLearningPaths()->get();
            if ($status) {
                $favorite_learning_paths = $favorite_learning_paths->filter(function ($path) use ($status) {
                    $enrollment = $path->user_learning_path_enrollment;
                    if (!$enrollment) return false;
                    if ($status == 'not_started') {
                        return $enrollment->status == 1;
                    } elseif ($status == 'in_progress') {
                        return $enrollment->status == 2;
                    } elseif ($status == 'completed') {
                        return $enrollment->status == 3;
                    }
                    return true;
                });
            }
            // Apply pagination after filtering
            $favorite_learning_paths = $favorite_learning_paths->forPage($page, $perPage);
        }

        return view('learner.type-favorite-courses', compact('favorites', 'favorite_learning_paths', 'type'));
    }

    public function learning_path(Request $request)
    {
        $status = $request->input('status');
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 6); // default per page

        $user = User::find(auth()->id());
        // based on publish status
        $learning_paths = $user->learning_paths->where('publish_status', 1);

        // Filter by status if provided
        if ($status) {
            $learning_paths = $learning_paths->filter(function ($path) use ($status) {
                if (!isset($path->pivot) || !isset($path->pivot->status)) return false;

                return match ($status) {
                    'not_started' => $path->pivot->status == 1,
                    'in_progress' => $path->pivot->status == 2,
                    'completed'   => $path->pivot->status == 3,
                    default       => true,
                };
            });
        }

        // Apply pagination
        $paginated_learning_paths = $learning_paths->forPage($page, $perPage);

        $data['learner'] = $user;
        $data['favorites'] = $user->favorites()->pluck('course_id')->toArray();
        $data['learning_path_favorites'] = $user->favorites()->where('type', 2)->pluck('learning_path_id')->toArray();
        $data['page_title'] = 'Learning Paths';
        $data['my_learning_path'] = $paginated_learning_paths;

        if ($request->ajax()) {
            return view('learner.partials-learning-path-list', $data);
        }

        return view('learner.my-learning-paths', $data);
    }


    public function loadFavoriteLearningPaths()
    {
        $user = User::where('id', auth()->user()->id)->get()->first();
        $favorites =  $user->favoriteCourses()->get();
        return view('learner.favorite-courses', compact('favorites'));
    }

    public function markAllAsRead()
    {
        markasread();
        return response()->json([
            'message' => 'Notifications marked as read.',
        ]);
        // return redirect()->back();
    }

    public function markasread($id)
    {
        $notification = UserNotification::find($id);
        // Check if the notification exists
        if (!$notification) {
            return response()->json([
                'message' => 'Notification not found.',
            ], 404);
        }

        $notification->status = 1;
        $notification->save(); // Save the changes

        return response()->json([
            'message' => 'Notification marked as read.',
        ]);
    }

    public function notifications()
    {
        $page_title = "Notifications";
        $notifications = UserNotification::where('created_for', auth()->user()->id)->get();
        return view('notification.index', compact('page_title', 'notifications'));
    }

    public function notificationdelete($id)
    {
        $notification = UserNotification::find($id);
        $notification->delete();
        return redirect()->back()->with('success', 'Notification deleted successfully');
    }

    public function notificationdeleteall()
    {
        $notification = UserNotification::where('created_for', auth()->user()->id)->delete();
        return redirect()->back()->with('success', 'Notifications deleted successfully');
    }

    private function isContractorLearner($user = null): bool
    {
        $user = $user ?? auth()->user();

        return $user && $user->hasRole('learner') && (int) $user->learner_type === 0;
    }

    private function getUnenrolledPublicCoursesForLearner($user)
    {
        if ($this->isContractorLearner($user)) {
            return collect();
        }

        return Course::where('is_public', 1)
            ->where('publish', 1)
            ->get()
            ->filter(function ($course) {
                return !$course->user_course_enrollment;
            })
            ->map(function ($course) {
                $course->type = 'course';

                return $course;
            });
    }
}
