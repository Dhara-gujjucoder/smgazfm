<?php

namespace App\Http\Controllers;

use Throwable;
use App\Models\User;
use App\Models\Group;
use App\Models\Course;
use App\Models\Category;
use App\Jobs\GeneralCronJob;
use App\Models\LearningPath;
use App\Models\ScormSession;
use Illuminate\Http\Request;
use App\Models\GroupEnrollment;
use App\Models\CourseEnrollment;
use App\Models\UserNotification;
use Yajra\DataTables\DataTables;
use App\Services\SendGridService;
use App\Traits\LearningPathTrait;
use App\Models\CategoryConnection;
use App\Models\LearnerCertificate;
use App\Models\LearningPathCourse;
use App\Models\NotificationMaster;
use Illuminate\Support\Facades\DB;
use App\Models\CertificateSettings;
use Illuminate\Support\Facades\Auth;
use App\Models\LearningPathEnrollment;

class LearningPathController extends Controller
{
    use LearningPathTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data['page_title'] = 'Learning Paths';
        $data['learners'] =  User::role('learner')->where('status', 1)->get();
        $groups = Group::whereIn('id', Auth::user()->group_managers->pluck('id'))->with('categories')->get();
        $category_ids = $groups->pluck('categories')->flatten()->pluck('id')->unique()->toArray();
        $data['categories'] =  Category::when(auth()->user()->hasRole('manager'), function ($q) use ($category_ids) {
            $q->whereIn('id', $category_ids);
        })->active()->orderBy('title', 'asc')->get();

        if ($request->ajax()) {
            $data = LearningPath::with(['creator'])
                ->when(auth()->user()->hasRole('manager'), function ($q) use ($category_ids) {
                    $q->whereHas('categories', function ($q) use ($category_ids) {
                        $q->whereIn('category_id', $category_ids);
                    });
                })
                ->when($request->category_ids, function ($q) use ($request) {
                    $q->whereHas('categories', function ($q) use ($request) {
                        $q->where('categories_master.id', $request->category_ids);
                    });
                })
                ->withCount([
                    'learners as learners_count' => function ($query) {
                        $query->where('users.status', 1);
                    },
                    'learning_path_courses'
                ])
                ->get();

            // Get total count **after filters applied**
            $filteredCount = $data->count();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('creator', function ($row) {
                    return $row->creator->name ?? 'Unknown'; // Display total courses count
                })
                ->addColumn('learners_count', function ($row) {
                    return $row->learners_count; // Display total courses count
                })
                ->addColumn('courses_count', function ($row) {
                    return $row->learning_path_courses_count; // Display total courses count
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('d M Y');
                })
                ->editColumn('updated_at', function ($row) {
                    return $row->updated_at->format('d M Y');
                })
                ->editColumn('status', function ($row) {
                    return $row->publish_status ? '<div class="table-sm-btn round-border-btn greenbg"> Publish </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Unpublish </div>';
                })
                ->addColumn('categories', function ($row) {
                    $categories = $row->categories?->map(fn($c) => $c->title . category_type_suffix($c->type)) ?? collect();

                    if ($categories->count() > 1) {
                        $firstTwo = $categories->take(1)->implode(', ');
                        $allCategories = e($categories->implode(', ')); // escape for safety

                        return $firstTwo .
                            ' <button type="button" 
                                class="btn btn-sm btn-outline-primary data-table-popup-button view-all-categories" 
                                data-categories="' . $allCategories . '">
                            <i class="ti ti-info-circle"></i>
                            </button>';
                    } else {
                        return $categories->implode(', ');
                    }
                })
                ->addColumn('action', function ($row) {
                    $view_report = '&nbsp;<a href="' . route('learning-path.show', $row->id) . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn blackbg "
                    data-id="' . $row->id . '" data-name="' . $row->name . '"
                    data-status="' . $row->status . '">View Report</a>';

                    // $view_report = '&nbsp;<a href="' . route('course.show', $row->id) . '"
                    // class="btn btn-outline-warning btn-sm table-sm-btn blackbg "
                    // data-id="' . $row->id . '" data-name="' . $row->name . '"
                    // data-status="' . $row->status . '">View Report</a>';
                    $edit_btn = '&nbsp;<a href="' . route('learning-path.edit', $row->id) . '"
                    class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg "
                    data-id="' . $row->id . '" data-name="' . $row->name . '"
                    data-status="' . $row->status . '">Edit</a>';
                    $delete_btn = '<form action="' . route('learning-path.destroy', $row->id) . '" method="post" class="delete-learning-path-form course-delete-btn" data-id="' . $row->id . '">'
                        . csrf_field()
                        . method_field('DELETE')
                        . '<button class="deleteLearningPath btn btn-outline-danger btn-sm table-sm-btn redbg" data-id="' . $row->id . '" type="button">Delete</button>'
                        . '</form>';

                    // $delete_btn  = '&nbsp;<button
                    // class=" btn btn-outline-danger btn-sm deleteLearningPath table-sm-btn redbg "
                    // data-id="' . $row->id . '">Delete</button>';

                    $action_btn = '';

                    // Check if logged-in user is ID 1

                    (Auth::user()->can('view report')) ? $action_btn .= $view_report : '';
                    (Auth::user()->can('edit learningpath') && ($row->getRawOriginal('status') == 1)) ? $action_btn .= $edit_btn : '';
                    (Auth::user()->can('delete learningpath')) ? $action_btn .= $delete_btn : '';
                    return $action_btn;
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status', 'categories'])
                ->make(true);
        }
        return view('learning-path.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request The incoming HTTP request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:courses|string|max:255',
            'course_ids' => 'required|array',
            'course_ids.*' => 'exists:courses,id',
            'cover_image' => 'required|image|mimes:jpg,png,jpeg|max:' . (config('custom.max_image_size') * 1024),
        ], [
            'title.required' => 'The Title field is required.',
            'course_ids.required' => 'Please select at least one course.',
            'course_ids.array' => 'Please select at least one course.',
            'course_ids.*.exists' => 'The selected course is invalid.',
            'cover_image.required' => 'The Cover Image field is required.',
            'cover_image.image' => 'The Cover Image must be a valid image file.',
            'cover_image.mimes' => 'The Cover Image must be a JPG, PNG, or JPEG file.',
            'cover_image.max' => 'The Cover Image may not be greater than ' . config('custom.max_image_size') . 'MB.',
        ]);

        try {

            DB::beginTransaction(); // Start transaction

            $media = storeImageToLibrary($request->file('cover_image'));

            $slug = strtoupper(implode('-', array_map(function () {
                return bin2hex(random_bytes(3)); // Generates a 6-character string
            }, range(1, 3))));
            // $imagePath = $request->file('cover_image')->store('courses/cover_image', 'public');
            // $slug = Str::slug($request->title); // Generate slug from title
            $certificate = CertificateSettings::default()->first();
            $learningPath = LearningPath::create([
                'title' => $request->title,
                'slug' => $slug,
                'cover_image_media_id' => $media->id,
                'status' => 1,
                'certificate_id' => $certificate->id,
                'created_by' => auth()->id(),
            ]);

            // Store courses for the path
            foreach ($request->course_ids as $key => $course_id) {

                $course = Course::findOrFail($course_id);
                LearningPathCourse::create([
                    'learning_path_id' => $learningPath->id,
                    'course_id' => $course_id,
                    'sequence' => $key + 1,
                    'due_type' => $course->due_type ?? null,
                    'due_date' => $course->due_date ?? null,
                    'due_in_days' => $course->due_in_days ?? null,
                ]);
            }

            //store categories for the path
            foreach ((array) $request->category_id as $categoryId) {
                CategoryConnection::updateOrCreate(
                    [
                        'ref_id'      => $learningPath->id,
                        'category_id' => $categoryId,
                        'ref_type'    => 4, // 4 = learning path
                    ],
                    [
                        'updated_at'  => now(),
                    ]
                );
            }

            DB::commit(); // Commit transaction if everything is successful

            // mail
            $data = [
                'learning_path_name' => $request->title,
            ];
            $to = User::role(['admin', 'super_admin'])->active()->pluck('email')->diff([auth()->user()->email])->toArray();
            $subject = getemailnotification(16)->email_subject;
            $htmlContent = view('emails.learning_path_add', ['data' => $data])->render();
            $sendGrid = new SendGridService();

            if (getemailnotification(16)->email_status == 1) {
                GeneralCronJob::dispatch($to, $subject, $htmlContent);
            }

            //Notification
            sendRoleBasedNotification(
                1,
                5,
                [
                    'createdby' => auth()->user()->name,
                    'learningpathname' => $request->title
                ],
                'learning-path.index'
            );

            return response()->json(['message' => 'Learning path created successfully.', 'redirection_url' => route('learning-path.edit', $learningPath->id)], 200);
        } catch (\Throwable $th) {
            dd($th);
            $message = $th->getMessage() ?: 'Something went wrong.';
            DB::rollBack(); // Rollback transaction if any error occurs
            // return response()->json([
            //     'errors' => ['message' => $message]
            // ], 422);
            return response()->json(['message' => $message], 500);
        }
    }

    public function addCourseLearningPath(Request $request)
    {
        $request->validate([
            'course_ids' => 'required|array',
            'course_ids.*' => 'exists:courses,id',
        ], [
            'course_ids.required' => 'Please select at least one course.',
            'course_ids.array' => 'Please select at least one course.',
            'course_ids.*.exists' => 'The selected course is invalid.',
        ]);

        try {

            DB::beginTransaction(); // Start transaction

            $learningPath = LearningPath::findOrFail($request->learning_path_id);

            if (!$learningPath) {
                return response()->json(['message' => 'Learning Path not found.'], 404);
            }

            // Store courses for the path
            foreach ($request->course_ids as $key => $course_id) {

                $course = Course::findOrFail($course_id);
                $seq = LearningPathCourse::where('learning_path_id', $learningPath->id)->orderBy('sequence', 'desc')->first()->sequence ?? 0; // Clear existing courses

                LearningPathCourse::create([
                    'learning_path_id' => $learningPath->id,
                    'course_id' => $course_id,
                    'sequence' => ($seq + 1),
                    'due_type' => $course->due_type ?? null,
                    'due_date' => $course->due_date ?? null,
                    'due_in_days' => $course->due_in_days ?? null,
                ]);


                $this->enroll_existing_learners_in_new_course($learningPath->id, $course_id);
            }
            // dd($learningPath);
            DB::commit(); // Commit transaction if everything is successful

            $learning_path_courses = $learningPath->courses->pluck('pivot.course_id');


            return response()->json(['message' => 'Course added successfully.', 'learning_path_courses' => $learning_path_courses], 200);
        } catch (\Throwable $th) {
            // dd($th);
            $message = $th->getMessage() ?: 'Something went wrong.';
            DB::rollBack(); // Rollback transaction if any error occurs

            return response()->json(['message' => $message], 500);
        }
    }


    /**
     * Handle reordering of courses.
     */
    public function reorder(Request $request)
    {
        $order = $request->order; // Expected: [{id: 1, position: 2}, {id: 2, position: 1}, ...]

        foreach ($order as $item) {
            LearningPathCourse::where('course_id', $item['course_id'])->update(['sequence' => $item['new_sequence']]);
        }

        return response()->json(['message' => 'Course order updated successfully!']);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Course $course The course to be edited
     * @return \Illuminate\Http\Response
     */
    public function edit(LearningPath $learning_path)
    {
        $data['learning_path'] = $learning_path;
        $data['page_title'] = $learning_path->title;
        $data['certificate'] = CertificateSettings::default()->first();
        $data['certificates'] = CertificateSettings::all();
        $data['categories'] =  Category::active()->orderBy('title', 'asc')->get();
        $exclude_ids = LearningPathCourse::whereNull('deleted_at')
            ->where('learning_path_id', $learning_path->id)
            ->pluck('course_id');
        // based on publish status
        $data['courses'] = Course::whereNotIn('id', $exclude_ids)
            ->where('publish', 1)
            ->orderBy('title', 'asc')
            ->get();
        return view('learning-path.edit', $data);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param Request $request The incoming HTTP request with updated course data
     * @param LearningPath $learning_path The course to be updated
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LearningPath  $learning_path)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:learning_paths,title,' . $learning_path->id,
            'cover_image' => 'nullable|image|mimes:jpg,png,jpeg|max:' . (config('custom.max_image_size') * 1024),
            'cover_image_media' => 'nullable|url',

        ], [
            'title.required' => 'The Title field is required',
            'cover_image.image' => 'The Cover Image must be a valid image file.',
            'cover_image.mimes' => 'The Cover Image must be a JPG, PNG, or JPEG file.',
            'cover_image.max' => 'The Cover Image may not be greater than ' . config('custom.max_image_size') . 'MB.',
            // 'file.required' => 'The SCORM File field is required',
            // 'image.required' => 'The Cover Image field is required'
        ]);

        $learning_path->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        if ($request->hasFile('cover_image')) {

            $media = storeImageToLibrary($request->file('cover_image'));

            // $imagePath = $request->file('cover_image')->store('courses/cover_image', 'public');
            $learning_path->cover_image_media_id = $media->id;
            $learning_path->save();
        }

        // If the image URL from the library is provided, store the URL in the database
        if ($request->has('cover_image_media') && filter_var($request->cover_image_media, FILTER_VALIDATE_URL)) {
            $learning_path->cover_image_media_id = $request->media_id;
            $learning_path->save();
        }

        //store and update categories for the path
        foreach ((array) $request->category_id as $categoryId) {
            CategoryConnection::updateOrCreate(
                [
                    'ref_id'      => $learning_path->id,
                    'category_id' => $categoryId,
                    'ref_type'    => 4, // 4 = learning path
                ],
                [
                    'updated_at'  => now(),
                ]
            );
        }

        // Step 2: Remove the ones not in request
        CategoryConnection::where('ref_id', $learning_path->id)
            ->where('ref_type', 4)
            ->whereNotIn('category_id', (array) $request->category_id)
            ->delete();

        return response()->json(['message' => 'Learning Path updated successfully!']);
    }
    /**
     * Handle reordering of courses.
     */
    // ,LearningPath $learning_path
    public function learning_path_activity(Request $request, $learning_path_id)
    {

        $allowedUserIds = Auth::user()->group_managers->flatMap(function ($group) {
            return $group->learners->pluck('id');
        })->unique()->toArray();
        $data['learning_path'] = LearningPath::withTrashed()->where('id', $learning_path_id)
            ->first();
        $data['page_title'] =  $data['learning_path']->title;
        $courseIds = $data['learning_path']->courses->pluck('id')->toArray();

        // get progress of learning path biased on enrollment status
        $data['progress'] = LearningPathEnrollment::where('learning_path_id', $learning_path_id)
            ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedUserIds) {
                $q->whereIn('user_id', $allowedUserIds);
            })->selectRaw("
        SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS in_progress,
        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS not_started
        ")->first();

        // get total scorm time of all courses in learning path
        $data['progress']['total_scorm_time'] = ScormSession::whereIn('course_id', $courseIds)
            ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedUserIds) {
                $q->whereIn('user_id', $allowedUserIds);
            })
            ->whereIn('user_id',  $data['learning_path']->learners->pluck('id')->toArray())
            ->sum('session_time');

        if ($request->ajax()) {
            //   dd($request->all());

            $LearningPath_sessions = $data['learning_path']->scorm_sessions()
                ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedUserIds) {
                    $q->whereIn('user_id', $allowedUserIds);
                })
                ->when($request->date_range && $request->date_range != 'all', function ($query) use ($request) {
                    $query->where('created_at', '>=', now()->subDays($request->date_range));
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
            // ->withTrashed();


            // Get total count **after filters applied**
            $filteredCount = $LearningPath_sessions->count();

            return DataTables::of($LearningPath_sessions)
                ->addIndexColumn()
                ->editColumn('user_id', function ($query) {
                    return "<div class='brand-div'>
                                <div class='brand-icon'><img src=" . getProfileImage($query->user->profile_path, $query->user->name) . " alt=''></div>
                                <div class='brand-info table-hed-title'>
                                    <h6><a href=" . route('learners.show', $query->user->id) . "  class='text-link-unline'>" . htmlspecialchars($query->user->name, ENT_QUOTES, 'UTF-8') . "</a>" . (($query->via_self) ? ' <i class="ti ti-user-check" data-bs-toggle="tooltip" data-bs-placement="top" title="Self Enrolled"></i>' : '') . "</h6>
                                </div>" . ($query->user->status == 0 ? "<div class='table-sm-btn round-border-btn darkgraybg'>Inactive</div>" : "") .
                        "</div>";
                })
                ->addColumn('learner_type', function ($query) {
                    return $query->user->learner_type_text  ?? '';
                })
                ->addColumn('company', function ($query) {
                    return $query->user->company ?? '';
                })
                ->addColumn('course.title', function ($query) {
                    return "<a class='text-link-unline' href=\"" . route('course.show', $query->course_id) . "\">" . $query->course->title  . "</a> " . ($query->course->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "") . ($query->course->publish == 0 ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : "");
                    // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
                })
                ->addColumn('lesson', function ($row) {
                    return $row->course->lesson ?? '';
                })

                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('d M Y, h:i A') ?? '';
                })
                ->addColumn('quiz', function ($row) {
                    return $row->quiz ?? '';
                })
                ->orderColumn('quiz', function ($query, $direction) {
                    $query->orderBy('score', $direction);
                })
                ->addColumn('duration', function ($row) {
                    return convertSecondsToHuman($row->session_time);
                })
                ->editColumn('completion', function ($query) {
                    $status = '<div class="table-status-cell">' . $query->statusBadge();
                    if ($query->completion == 3 && $query->course->userCourseEnrollment($query->user_id) && $query->course->userCourseEnrollment($query->user_id)?->learner_certificate && $query->course->certificate_status == 1) {
                        $encryptedId = encrypt($query->course->userCourseEnrollment($query->user_id)?->learner_certificate->id);
                        $status .= '<a class="text-link-unline" href="' . route('certi.download', ['id' => $encryptedId]) . '" download>Certificate<i class="ti ti-download"></i></a>';
                        if (auth()->user()->hasRole('super_admin')) {
                            $status .= '<a data-id="' . $encryptedId . '" class="btn btn-outline-warning btn-sm table-sm-btn bluebg sendcertificate" 
                            data-bs-toggle="tooltip" data-html="true" data-bs-placement="top" title="Regenerate the certificate and resend it to the learner">Regenerate</a>';
                        }
                    }
                    return $status . '</div>';
                })
                ->editColumn('completion_2', function ($query) {
                    return $query->status_display;
                })
                ->with('filteredCount', $filteredCount) // Pass filtered count to the response
                ->rawColumns(['action', 'course.title', 'status', 'user_id', 'details', 'quiz', 'completion'])
                ->make(true);
        }
        return view('learning-path.activity', $data);
    }

    public function show(Request $request, $learning_path_id)
    {
        $data['learning_path'] = LearningPath::withTrashed()->where('id', $learning_path_id)
            ->first();
        $data['page_title'] =  $data['learning_path']->title;
        $courseIds = $data['learning_path']->courses->pluck('id')->toArray();
        $allowedUserIds = Auth::user()->group_managers->flatMap(function ($group) {
            return $group->learners->pluck('id');
        })->unique()->toArray();
        // get progress of learning path biased on enrollment status
        $enrollments = LearningPathEnrollment::where('learning_path_id', $learning_path_id)
            ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedUserIds) {
                $q->whereIn('user_id', $allowedUserIds);
            })->withTrashed()->get();

        // get total scorm time of all courses in learning path
        $total_scorm_time = ScormSession::whereIn('course_id', $courseIds)
            ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedUserIds) {
                $q->whereIn('user_id', $allowedUserIds);
            })
            ->whereIn('user_id',  $data['learning_path']->learners->pluck('id')->toArray())
            ->sum('session_time');

        // get progress of learning path biased on enrollment status
        $data['progress'] = (object)[
            'completed'    => $enrollments->filter(fn($e) => $e->status == 3)->count(),
            'in_progress'  => $enrollments->filter(fn($e) => $e->status == 2)->count(),
            'not_started'  => $enrollments->filter(fn($e) => $e->status == 1)->count(),
            'total_scorm_time' => $total_scorm_time
        ];

        // return datatables for learning path status tab
        if ($request->ajax()) {
            $data = LearningPathEnrollment::where('learning_path_id', $learning_path_id)
                ->when(auth()->user()->hasRole('manager'), function ($query) use ($allowedUserIds) {
                    $query->whereIn('user_id', $allowedUserIds);
                })
                ->when($request->date_range && $request->date_range != 'all', function ($query) use ($request) {
                    $query->where('created_at', '>=', now()->subDays($request->date_range));
                    // $query->whereHas('last_scorm_session_for_user', function ($q) use ($request) {
                    // });
                })
                ->when($request->learner_ids, function ($query) use ($request) {
                    $query->whereIn('user_id', $request->learner_ids);
                })

                ->when($request->group_ids, function ($query) use ($request) {
                    // Filter by group
                    $userIds = DB::table('group_users')
                        ->whereIn('group_id', $request->group_ids)
                        ->pluck('user_id');
                    $query->whereIn('user_id', $userIds);
                })
                ->withTrashed();


            // Get total count **after filters applied**
            $filteredCount = $data->count();

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('user_id', function ($query) {
                    return "<div class='brand-div'>
                                <div class='brand-icon'><img src=" . getProfileImage($query->user->profile_path, $query->user->name) . " alt=''></div>
                                <div class='brand-info table-hed-title'>
                                    <h6><a href=" . route('learners.show', $query->user->id) . "  class='text-link-unline'>" . htmlspecialchars($query->user->name, ENT_QUOTES, 'UTF-8') . "</a>" . (($query->via_self) ? ' <i class="ti ti-user-check" data-bs-toggle="tooltip" data-bs-placement="top" title="Self Enrolled"></i>' : '') . "</h6>
                                </div>" . ($query->user->status == 0 ? "<div class='table-sm-btn round-border-btn darkgraybg'>Inactive</div>" : "") .
                        "</div>";
                })
                ->addColumn('learner_type', function ($query) {
                    return $query->user->learner_type_text ?? '';
                })
                ->addColumn('company', function ($query) {
                    return $query->user->company ?? '';
                })
                ->addColumn('details', function ($row) {
                    $courses = $row->learningPath->all_learning_path_courses()->withTrashed()->get();
                    if ($courses->isEmpty()) {
                        return ''; // No button if there are no SCORM sessions
                    }
                    $user_id = $row->user->id;
                    $path_enrollment = $row;
                    // Render the Blade view for the accordion content
                    return view('scorm.learning_path_courses', compact('courses', 'user_id', 'path_enrollment'))->render();
                })
                ->editColumn('updated_at', function ($row) {
                    return $row->last_scorm_session_for_user()?->updated_at->format('d M Y, h:i A') ?? '';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('d M Y, h:i A') ?? '';
                })

                ->addColumn('duration', function ($row) {
                    return convertSecondsToHuman($row->scorm_sessions()->sum('session_time'));
                })
                ->editColumn('status', function ($row) {
                    $status = '<div class="table-status-cell">' . $row->statusBadge();

                    if ($row->status == 3  && $row->learner_certificate && $row->learningPath?->certificate_status == 1) {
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
                ->filterColumn('user_id', function ($query, $keyword) {
                    $query->whereHas('user', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('status', function ($query, $keyword) {
                    $statusMap = [
                        'completed' => 3,
                        'inprogress' => 2,
                        'notstarted' => 1,
                    ];
                    $status = strtolower(str_replace(' ', '', $keyword));
                    if (isset($statusMap[$status])) {
                        $query->where('status', $statusMap[$status]);
                    }
                })
                ->with('filteredCount', $filteredCount) // Pass filtered count to the response
                ->rawColumns(['action', 'status', 'user_id', 'details', 'quiz'])
                ->make(true);
        }
        return view('learning-path.show', $data);
    }
    public function learning_path_courses(Request $request, $learning_path_id)
    {
        $data['learning_path'] = LearningPath::withTrashed()->where('id', $learning_path_id)
            ->first();
        $data['page_title'] =  $data['learning_path']->title;

        $courseIds = $data['learning_path']->courses->pluck('id')->toArray();
        $allowedUserIds = Auth::user()->group_managers->flatMap(function ($group) {
            return $group->learners->pluck('id');
        })->unique()->toArray();
        // get progress of learning path biased on enrollment status
        $enrollments = LearningPathEnrollment::withTrashed()->where('learning_path_id', $learning_path_id)
            ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedUserIds) {
                $q->whereIn('user_id', $allowedUserIds);
            })->get();
        // get total scorm time of all courses in learning path
        $total_scorm_time = 3550;

        // get progress of learning path biased on enrollment status
        $data['progress'] = (object)[
            'completed'    => $enrollments->filter(fn($e) => $e->status == 3)->count(),
            'in_progress'  => $enrollments->filter(fn($e) => $e->status == 2)->count(),
            'not_started'  => $enrollments->filter(fn($e) => $e->status == 1)->count(),
            'total_scorm_time' => $total_scorm_time
        ];


        $groups = Group::whereIn('id', Auth::user()->group_managers->pluck('id'))->with('categories')->get();
        $category_ids = $groups->pluck('categories')->flatten()->pluck('id')->unique()->toArray();
        if ($request->ajax()) {
            //   dd($request->all());

            $learning_path_data = LearningPathCourse::where('learning_path_id', $learning_path_id)
                ->when(auth()->user()->hasRole('manager'), function ($query) use ($category_ids) {
                    $query->whereHas('course', function ($subQuery) use ($category_ids) {
                        $subQuery->whereHas('categories', function ($q) use ($category_ids) {
                            $q->whereIn('category_id', $category_ids);
                        });
                    });
                })
                ->when($request->exclude_deleted, function ($query) {
                    $query->whereHas('course', function ($subQuery) {
                        $subQuery->whereNull('deleted_at');
                    });
                })
                // Include soft-deleted LearningPathCourse entries
                ->when($request->include_removed, function ($query) {
                    $query->withTrashed();
                })
                ->with(['course', 'course.creator'])
                ->orderBy('sequence', 'asc');

            // Get total count **after filters applied**
            $filteredCount = $learning_path_data->count();

            return DataTables::of($learning_path_data)
                // ->addIndexColumn()
                ->addColumn('title', function ($row) {
                    // return $row->course->title;
                    return '<div class="tableimg-title">
                                    <div class="cou-table-img"><img src="' . $row->course->cover_image_path . '" alt=""></div>
                                    <div class="cou-table-title">' . $row->course->title  . '</div>
                                </div>'; // Display total courses count
                })
                ->addColumn('course_title', function ($row) {
                    return '<div class="tableimg-title">
                                    <div class="cou-table-img"><img src="' . $row->course->cover_image_path . '" alt=""></div>
                                    <div class="cou-table-title"><a class="text-link-unline" href="' . route('course.show', $row->course_id) . '">' . $row->course->title . '</a></div>' . ($row->course->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "") . ($row->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Removed</div>" : "") . ($row->course->publish == 0 ? "<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : "") . '</div>';
                })
                ->addColumn('icon', function ($row) {
                    return '<i class="ti ti-menu-2"></i>'; // Display total courses count
                })
                ->addColumn('avg_duration', function ($row) {
                    return $row->avg_duration ?? ''; // Display total courses count
                })

                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('d M Y');
                })
                ->addColumn('lesson_count', function ($row) {
                    return $row->course->lesson ?? 0; // Use your actual DB column
                })
                ->editColumn('updated_at', function ($row) {
                    return $row->updated_at->format('d M Y');
                })
                // based on publish status
                ->editColumn('status', function ($row) {
                    return $row->course->publish ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
                })
                ->addColumn('action', function ($row) {

                    $view_report = '&nbsp;<a href="' . route('course.show', $row->course->id) . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn blackbg "
                    data-id="' . $row->course->id . '" data-name="' . $row->name . '"
                    data-status="' . $row->status . '">View Report</a>';
                    $setting_btn = '&nbsp;<a href="javascript:void(0);" class="btn table-sm-btn setting_icon" data-bs-toggle="modal" data-bs-target="#courseDueDateModal"  data-id="' . $row->id . '" data-name="' . $row->name . '" onclick="setDueDateModalData(\'' . $row->course_id . '\', \'' . $row->due_type . '\', \'' . $row->due_date . '\', \'' . $row->due_in_days . '\',\'' . $row->course->title . '\' )"
                    data-status="' . $row->status . '"><i class="ti ti-settings"></i></a>';

                    //         $delete_btn = '&nbsp;<form action="' . route('learning-path.course.remove', ['id' => $row->id]) . '" method="post" class="delete-form" data-id="' . $row->id . '">'
                    //         . csrf_field() . method_field('DELETE') . '
                    //     <button type="button" class="btn btn-outline-danger btn-sm deleteGroup table-sm-btn redbg">
                    //          ' . __('Delete') . '
                    //     </button>
                    // </form>';
                    // deleteLearningCourse
                    $delete_btn  = '&nbsp;<button
                    class="deleteLearningCourse btn btn-outline-danger btn-sm table-sm-btn redbg "
                    data-id="' . $row->id . '" data-action="' . route('learning-path.course.remove', ['id' => $row->id]) . '" >Delete</button>';

                    $action_btn = '';

                    // Check if logged-in user has permission

                    (Auth::user()->can('course setting')) ? $action_btn .= $setting_btn : '';
                    (Auth::user()->can('view report')) ? $action_btn .= $view_report : '';

                    (Auth::user()->can('delete course')) ? $action_btn .= $delete_btn : '';
                    return $action_btn;
                })
                ->filterColumn('title', function ($query, $keyword) {
                    $query->whereHas('course', function ($q) use ($keyword) {
                        $q->where('title', 'LIKE', "%$keyword%");
                    });
                })

                ->filterColumn('course_title', function ($query, $keyword) {
                    $query->whereHas('course', function ($q) use ($keyword) {
                        $q->where('title', 'LIKE', "%$keyword%");
                    });
                })

                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status', 'title', 'icon', 'course_title'])
                ->make(true);
        }
        return view('learning-path.courses', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request The incoming HTTP request
     * @param LearningPath $learning_path The learning path to be updated
     * @return \Illuminate\Http\Response
     */
    public function changeStatus(Request $request, LearningPath $learning_path)
    {
        $learning_path->publish_status = !$learning_path->publish_status;
        $learning_path->save();

        return response()->json(['message' => 'Learning path status updated successfully.']);
    }

    /**
     * Change the estimated duration of the specified course.
     *
     * @param Request $request The incoming HTTP request with duration data
     * @param int $id The ID of the course to change the duration
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeDuration(Request $request, $id)
    {
        $learning_path = LearningPath::findOrFail($id);
        $learning_path->show_estimated_duration = $request->show_estimated_duration;
        $learning_path->estimated_duration = $request->hour . ':' . $request->min; //12:30
        $learning_path->save();
        return response()->json([
            'message' => 'Learning Path duration changed successfully.',
            'status' => $learning_path->publish_status,
        ]);
    }


    public function changeCertificateStatus(Request $request, $id)
    {
        $learning_path = LearningPath::findOrFail($id);

        if ($learning_path) {
            $learning_path->certificate_status = $request->certificate_status; // Toggle certificate status
            $certificate = CertificateSettings::default()->first();
            if ($request->certificate_status == 0) {
                $learning_path->certificate_id = null;
            } else {
                $learning_path->certificate_id = $certificate->id;
            }
            $learning_path->save();
            return response()->json([
                'message' => 'Certificate status changed successfully.',
                'certificate_id' => $certificate->id,
                'certificate_name' => $certificate->certificate_name,
            ]);
        } else {
            return response()->json([
                'message' => 'Course not found.',
            ], 404);
        }
    }

    public function setCertificate(Request $request, $id)
    {
        $learning_path = LearningPath::findOrFail($id);
        $certificate = CertificateSettings::find($request->certificate_id);
        if ($learning_path) {
            $learning_path->certificate_id = $request->certificate_id;
            $learning_path->save();
            return response()->json([
                'message' => 'Certificate set successfully.',
                'certificate_name' => $certificate->certificate_name,
                'certificate_id' => $certificate->id
            ]);
        } else {
            return response()->json([
                'message' => 'Certificate not found.',
            ], 404);
        }
    }


    public function removeCoverImage($id)
    {
        $learning_path = LearningPath::findOrFail($id);

        if ($learning_path->cover_image_media_id) {
            // Delete the image file from the server (optional)
            // Storage::delete($course->cover_image_media?->image_path);

            // Remove the cover image reference from the database
            $learning_path->cover_image_media_id = null;
            $learning_path->save();

            return response()->json(['message' => 'Cover image deleted successfully.']);
        }

        return response()->json(['message' => 'No cover image found.'], 404);
    }


    /**
     * Searches for learning paths based on the given search string.
     * The search is case-insensitive and will return only active learning paths.
     * The response will be a JSON array of learning path objects.
     *
     * @param \Illuminate\Http\Request $request The incoming HTTP request containing the search query
     * @return \Illuminate\Http\JsonResponse
     */


    public function searchLearningPath(Request $request)
    {
        $search = $request->search;
        $learning_paths = LearningPath::where('title', 'like', '%' . $search . '%')->where('status', 1)->get();
        return response()->json($learning_paths);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy_course($id)
    {
        $learning_path_course = LearningPathCourse::findOrFail($id);
        $learning_path_course->delete();
        return response()->json(['success' => true, 'message' => 'Course deleted successfully.']);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param int $id Learning Path Course ID
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $learning_path = LearningPath::findOrFail($id);
            DB::beginTransaction();
            LearningPathEnrollment::where('learning_path_id', $id)->forceDelete();
            CourseEnrollment::where('learning_path_id', $id)->forceDelete();
            GroupEnrollment::where('learning_path_id', $id)->forceDelete();
            LearningPathCourse::where('learning_path_id', $id)->forceDelete();
            CategoryConnection::where('ref_id', $id)->where('ref_type', 4)->delete();
            $learning_path->forceDelete();
            DB::commit();
            return redirect()->route('learning-path.index')->with('success', 'LearningPath deleted successfully.');
        } catch (Throwable $e) {
            // roll back all pending database changes.
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to delete the course. Please try again.');
        }
    }

    public function isDeletable($id)
    {
        $learningPath = LearningPath::with('courses', 'learners', 'categories')->find($id);
        $learners_count = $learningPath->learners->count();
        $courses_count = $learningPath->courses->count();
        $categories_count = $learningPath->categories->count();
        $groups = GroupEnrollment::with('group')->where('learning_path_id', $id)->get();
        // $courseIds = $learningPath->courses->pluck('id')->toArray();
        // $learnerIds = $learningPath->learners->pluck('id')->toArray();
        // $scormCount = ScormSession::whereIn('course_id', $courseIds)->whereIn('user_id', $learnerIds)->count();
        $learning_path_certificates = LearnerCertificate::whereIn('learning_path_id', [$id])->count();

        if ($learners_count > 0 || $courses_count > 0 || $categories_count > 0 || $groups->count() > 0 || $learning_path_certificates > 0) {
            $htmlMessage = "<div><div>There are {$learners_count} Learner(s) and {$courses_count} Courses(s) present in this Learning Path.";
            $restrictionDetails = [];

            if ($categories_count > 0) {
                $category_names = $learningPath->categories->pluck('title')->toArray();
                $restrictionDetails['Categories'] = $category_names;
            }

            if ($courses_count > 0) {
                $course_name = $learningPath->courses->pluck('title')->toArray();
                $restrictionDetails['Courses'] = $course_name;
            }

            if ($groups->count() > 0) {
                $group_names = $groups->pluck('group.name')->toArray();
                $restrictionDetails['Groups'] = $group_names;
            }

            if (!empty($restrictionDetails)) {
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

                    if ($type == 'Learning Paths') {
                        $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> All the course related enrollments will also be removed from above learning paths.</p></div>';
                    }
                }
                $htmlMessage .= '</ul></div>';
            }

            $notes = [];

            if ($learning_path_certificates > 0) {
                $notes[] = 'There are some activities associated with learners in this learning path. As a result, you can no longer delete the learning path you can only Unpublish it.';
            }

            if ($categories_count > 0) {
                $notes[] = 'There are some categories associated with this learning path.';
            }

            if ($courses_count > 0) {
                $notes[] = 'There are some courses associated with this learning path.';
            }

            if ($groups->count() > 0) {
                $notes[] = 'There are some groups associated with this learning path.';
            }

            if (!empty($notes)) {
                $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> ';
                $htmlMessage .= implode(' ', $notes);
                $htmlMessage .= '</p></div>';
            }

            $htmlMessage .= "</div></div>";

            if ($learning_path_certificates > 0) {
                // IF there is any activity, Learning path is not deletable
                return response()->json([
                    'is_deletable' => false,
                    'message' => $htmlMessage,
                ]);
            } else {
                return response()->json([
                    'is_deletable' => true,
                    'message' => $htmlMessage
                ]);
            }
        }

        return response()->json([
            'is_deletable' => true,
            'message' => 'Are you sure you want to permanently delete this course? This action cannot be undone.'
        ]);
    }

    public function deactive($id)
    {
        $learningPath = LearningPath::find($id);

        if (!$learningPath) {
            return response()->json(['msg' => 'Learning Path not found.']);
        }

        try {
            $learningPath->publish_status = 0;
            $learningPath->save();

            return response()->json([
                'msg' => 'Learning Path has been successfully set to unpublished.',
                'status' => 'success'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'msg' => 'Failed to unpublish Learning Path.',
                'status' => 'error'
            ]);
        }
    }
}
