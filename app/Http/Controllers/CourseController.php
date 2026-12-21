<?php

namespace App\Http\Controllers;

use App\Imports\CoursesImport;
use App\Jobs\GeneralCronJob;
use App\Models\Category;
use App\Models\CategoryConnection;
use App\Models\CertificateSettings;
use App\Models\Company;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseForContractor;
use App\Models\CourseVersion;
use App\Models\Group;
use App\Models\GroupEnrollment;
use App\Models\GroupUser;
use App\Models\LearningPath;
use App\Models\LearningPathCourse;
use App\Models\NotificationMaster;
use App\Models\ScormSession;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\CourseDataTableService;
use App\Services\SendGridService;
use App\Traits\ScormTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;
use Yajra\DataTables\DataTables;

class CourseController extends Controller
{
    use ScormTrait;

    /**
     * Display a listing of the resource.
     *
     * @param Request $request The incoming HTTP request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, CourseDataTableService $dataTableService)
    {
        $data['page_title'] = 'Courses';
        $data['categories'] =  Category::active()->orderBy('title', 'asc')->get();
        $data['learners'] =  User::role('learner')->get();
        if ($request->ajax()) {
            return $dataTableService->get($request);
        }
        return view('course.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {}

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
            'category_id' => 'nullable|array',
            'SCORM_file' => 'required|mimes:zip|max:' . (config('custom.max_scorm_file_size') * 1024),
            'cover_image' => 'required|image|mimes:jpg,png,jpeg|max:' . (config('custom.max_image_size') * 1024),
        ], [
            'title.required' => 'The Title field is required.',
            'SCORM_file.required' => 'The SCORM File field is required.',
            'SCORM_file.mimes' => 'The SCORM File must be a ZIP file.',
            'SCORM_file.max' => 'The SCORM File may not be greater than ' . config('custom.max_scorm_file_size') . 'MB.',
            'cover_image.required' => 'The Cover Image field is required.',
            'cover_image.image' => 'The Cover Image must be a valid image file.',
            'cover_image.mimes' => 'The Cover Image must be a JPG, PNG, or JPEG file.',
            'cover_image.max' => 'The Cover Image may not be greater than ' . config('custom.max_image_size') . 'MB.',
        ]);

        try {
            DB::beginTransaction(); // Start transaction
            // Process uploaded files and course creation
            $filePath = $request->file('SCORM_file')->store('courses/SCORM_file', 'public');

            $media = storeImageToLibrary($request->file('cover_image'));

            $slug = strtoupper(implode('-', array_map(function () {
                return bin2hex(random_bytes(3)); // Generates a 6-character string
            }, range(1, 3))));
            // $imagePath = $request->file('cover_image')->store('courses/cover_image', 'public');
            // $slug = Str::slug($request->title); // Generate slug from title
            $certificate = CertificateSettings::default()->first();
            $course = Course::create([
                'title' => $request->title,
                'course_file' => $filePath,
                'slug' => $slug,
                'cover_image_media_id' => $media->id,
                'status' => 0,
                'is_public' => $request->boolean('is_public'),
                'certificate_id' => $certificate->id,
                'created_by' => auth()->id(),
            ]);

            if ($request->has('category_id')) {

                //store and update categories for the path
                foreach ((array) $request->category_id as $categoryId) {
                    CategoryConnection::updateOrCreate(
                        [
                            'ref_id'      => $course->id,
                            'category_id' => $categoryId,
                            'ref_type'    => 1, // 1 = course
                        ],
                        [
                            'updated_at'  => now(),
                        ]
                    );
                }
            }

            $serverFile = $this->filePathUrl($request->file('SCORM_file'));
            $result = $this->getScormUrl($serverFile['link'], $request->get('host'));

            if ($result) {
                $course->course_url = $result['url'];
                $course->scorm_title = $result['title'];
                $course->scorm_version = $result['version'];
                $course->scorm_identifier = $result['identifier'];
                $course->lesson = $result['no_of_lesson'];
                $course->status = 1;
                $course->save();

                // Create new course version
                $newVersion = CourseVersion::create([
                    'course_id' => $course->id,
                    'version' => '1',
                    'is_latest' => true,
                ]);

                DB::commit(); // Commit transaction if everything is successful

                // mail
                $data = [
                    'course_name' => $request->title,
                ];
                $to = User::role(['admin', 'super_admin'])->active()->pluck('email')->diff([auth()->user()->email])->toArray();
                $subject = getemailnotification(17)->email_subject;
                $htmlContent = view('emails.course_add', ['data' => $data])->render();
                $sendGrid = new SendGridService();

                if (getemailnotification(17)->email_status == 1) {
                    GeneralCronJob::dispatch($to, $subject, $htmlContent);
                }

                //Notification
                sendRoleBasedNotification(
                    1,
                    4,
                    [
                        'createdby' => auth()->user()->name,
                        'coursename' => $request->title
                    ],
                    'course.index'
                );
                return response()->json(['message' => 'Course created successfully.', 'redirection_url' => route('course.edit', $course->id)], 200);
            } else {
                DB::rollBack(); // Rollback transaction if SCORM URL generation fails
                return response()->json(['errors' => ['SCORM_file' => 'The uploaded SCORM file is not compatible.']], 422);
                // return response()->json(['message' => trans('File is invalid')], 400);
            }
        } catch (\Throwable $th) {
            // dd($th);
            $message = $th->getMessage() ?: 'Something went wrong.';
            DB::rollBack(); // Rollback transaction if any error occurs
            return response()->json([
                'errors' => ['SCORM_file' => $message]
            ], 422);
            // return response()->json(['message' => 'Something went wrong.'], 500);
        }

        return response()->json(['message' => 'Course added successfully!']);
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request The incoming HTTP request
     * @param Course $course The course to display
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $course_id)
    {
        $course = Course::withTrashed()->where('id', $course_id)->first();
        $data['page_title'] = $course->title;
        $data['course'] = $course;
        $data['companies'] = Company::get();

        $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))->pluck('user_id')->toArray();
        $contractors = User::externalContractors()->pluck('id')->toArray();
        $allowedLearnerIds = array_merge($allowedLearnerIds, $contractors);
        $data['allowedLearnerIds'] = $allowedLearnerIds;
        $data['allowedGroupIds'] = Auth::user()->group_managers->pluck('id')->toArray();



        $data['progress'] = CourseEnrollment::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })->selectRaw("
                        SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS completed,
                        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS in_progress,
                        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS not_started,
                        ROUND(AVG(CASE WHEN status = 3 THEN quiz_score END), 0) AS completed_avg_percentage
                    ")
            ->where('course_id', $course->id)
            ->withTrashed()
            ->first();


        $scormQuery = ScormSession::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })->where('course_id', $course->id);
        $data['progress']->total_scorm_time = $scormQuery->sum('session_time');

        if ($request->ajax()) {
            $data = CourseEnrollment::where('course_id', $course->id)
                ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
                    $q->whereIn('user_id', $allowedLearnerIds);
                })
                ->when($request->date_range && $request->date_range != 'all', function ($query) use ($request) {
                    $query->whereHas('last_scorm_session_for_user', function ($q) use ($request) {
                        $q->where('updated_at', '>=', now()->subDays($request->date_range));
                    });
                })
                ->when($request->learner_ids, function ($query) use ($request) {
                    $query->whereIn('user_id', $request->learner_ids);
                })
                ->when($request->company_id && $request->company_id != 'all', function ($query) use ($request) {
                    $query->whereHas('user', function ($q) use ($request) {
                        $q->where('company_id', $request->company_id);
                    });
                })
                ->when($request->group_ids, function ($query) use ($request) {
                    // Filter by group
                    $userIds = DB::table('group_users')
                        ->whereIn('group_id', $request->group_ids)
                        ->pluck('user_id');
                    $query->whereIn('user_id', $userIds);
                })->withTrashed();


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
                    // return $query->user->learner_type == 1 ? "Employee" : "External Contractor";
                    return $query->user->learner_type_text;
                })
                ->addColumn('email', function ($query) {
                    return $query->user->email ?? '';
                })
                ->addColumn('company', function ($query) {
                    return $query->user->company ?? '';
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
                    return $row->last_scorm_session?->updated_at->format('d M Y, h:i A') ?? '';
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
                ->with('filteredCount', $filteredCount) // Pass filtered count to the response
                ->rawColumns(['action', 'status', 'user_id', 'details', 'quiz'])
                ->make(true);
        }
        return view('course.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Course $course The course to be edited
     * @return \Illuminate\Http\Response
     */
    public function edit(Course $course)
    {
        $data['course'] = $course;
        $data['page_title'] = $course->title;
        $data['certificate'] = CertificateSettings::default()->first();
        $data['certificates'] = CertificateSettings::all();
        $data['categories'] =  Category::active()->get();
        return view('course.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request The incoming HTTP request with updated course data
     * @param Course $course The course to be updated
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:courses,title,' . $course->id,
            'category_id' => 'nullable|array',
            // 'description' => '',
            // 'file' => 'required|mimes:zip',
            'cover_image' => 'nullable|image|mimes:jpg,png,jpeg|max:' . (config('custom.max_image_size') * 1024),
            'cover_image_media' => 'nullable|url',

        ], [
            'title.required' => 'The Title field is required',
            'category_id.required' => 'The Categories field is required',

            'cover_image.image' => 'The Cover Image must be a valid image file.',
            'cover_image.mimes' => 'The Cover Image must be a JPG, PNG, or JPEG file.',
            'cover_image.max' => 'The Cover Image may not be greater than ' . config('custom.max_image_size') . 'MB.',
            // 'file.required' => 'The SCORM File field is required',
            // 'image.required' => 'The Cover Image field is required'
        ]);

        $course->update([
            'title' => $request->title,
            'description' => $request->description,
            'quiz_percentage' => $request->quiz_percentage,
            'is_public' => $request->boolean('is_public'),
        ]);

        if ($request->hasFile('cover_image')) {

            $media = storeImageToLibrary($request->file('cover_image'));

            // $imagePath = $request->file('cover_image')->store('courses/cover_image', 'public');
            $course->cover_image_media_id = $media->id;
            $course->save();
        }

        // If the image URL from the library is provided, store the URL in the database
        if ($request->has('cover_image_media') && filter_var($request->cover_image_media, FILTER_VALIDATE_URL)) {
            $course->cover_image_media_id = $request->media_id;
            $course->save();
        }

        // store and update categories for the course
        foreach ((array) $request->category_id as $categoryId) {
            CategoryConnection::updateOrCreate(
                [
                    'ref_id'      => $course->id,
                    'category_id' => $categoryId,
                    'ref_type'    => 1, // 1 = course
                ],
                [
                    'updated_at'  => now(),
                ]
            );
        }

        // Step 2: Remove the ones not in request
        CategoryConnection::where('ref_id', $course->id)
            ->where('ref_type', 1)
            ->whereNotIn('category_id', (array) $request->category_id)
            ->delete();

        return response()->json(['message' => 'Course updated successfully!']);
    }

    public function bulkUpdateVisibility(Request $request)
    {
        $request->validate([
            'ids'       => 'required|array',
            'ids.*'     => 'integer|exists:courses,id',
            'is_public' => 'required|in:0,1',
        ]);

        Course::whereIn('id', $request->ids)->update(['is_public' => $request->is_public]);

        $label = $request->is_public == 1 ? 'Public' : 'Private';
        return response()->json(['message' => "Selected courses marked as {$label} successfully."]);
    }

    public function toggleVisibility($id)
    {
        $course = Course::findOrFail($id);
        $course->is_public = !$course->is_public;
        $course->save();

        $label = $course->is_public ? 'Public' : 'Private';
        return response()->json(['message' => "Course marked as {$label} successfully.", 'is_public' => $course->is_public]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $id The ID of the course to be deleted
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();
            $course = Course::findOrFail($id);
            $scormFolder = dirname(dirname($course->course_url));
            $this->deleteScormFolder($course->course_url);
            $this->deleteScormFile($course->course_file);
            // $existingImagePath = $course->cover_image_media->image_path;
            // Storage::disk('public')->delete($existingImagePath);
            CourseEnrollment::where('course_id', $id)->forceDelete();
            GroupEnrollment::where('course_id', $id)->forceDelete();
            LearningPathCourse::where('course_id', $id)->forceDelete();
            CategoryConnection::where('ref_id', $id)->where('ref_type', 1)->delete();
            CourseForContractor::where('course_id', $id)->delete();
            CourseVersion::where('course_id', $id)->delete();
            $course->forceDelete(); //Instead of soft delete
            DB::commit();
            return redirect()->route('course.index')->with('success', 'Course deleted successfully.');
        } catch (Throwable $e) {
            // roll back all pending database changes.
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to delete the course. Please try again.');
        }
    }

    /**
     * Toggle the publish status of the specified course.
     *
     * @param int $id The ID of the course to change status
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeStatus($id)
    {
        $course = Course::findOrFail($id);
        $course->publish = !$course->publish; // Toggle status
        $course->save();
        return response()->json([
            'message' => 'Course status changed successfully.',
            'status' => $course->publish,
        ]);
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
        $course = Course::findOrFail($id);
        $course->show_estimated_duration = $request->show_estimated_duration;
        $course->estimated_duration = $request->hour . ':' . $request->min; //12:30
        $course->save();
        return response()->json([
            'message' => 'Course duration changed successfully.',
            'status' => $course->publish,
        ]);
    }

    public function changeDueDate(Request $request, $id)
    {

        // Define validation rules
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:date,day,0', // Ensures type is either 'date', 'day' or '0' (None)
            'date' => 'nullable|required_if:type,date|date_format:d/m/Y', // Validate date if 'date' type is selected
            'day' => 'nullable|required_if:type,day|integer|min:1', // Validate day if 'day' type is selected
        ], [
            'type.required' => 'The type is required.',
            'type.in' => 'The selected type is invalid.',
            'date.required_if' => 'The due date is required when "Date" is selected.',
            'date.date_format' => 'The due date must be in the format DD/MM/YYYY.',
            'day.required_if' => 'The number of days is required when "Days" is selected.',
            'day.integer' => 'The number of days must be a valid number.',
            'day.min' => 'The number of days must be at least 1.'
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        if ($request->is_learning_path) {
            $course = LearningPathCourse::where('learning_path_id', $request->learning_path_id)->where('course_id', $id)->first();
        } else {
            $course = Course::findOrFail($id);
        }

        // Check if course exists
        if (!$course) {
            return response()->json([
                'errors' => ['type' => ['Course not found.']]
            ], 422);
        }
        if ($request->type === 'date') {
            $date = \DateTime::createFromFormat('d/m/Y', $request->date);
            $course->due_date = $date ? $date->format('Y-m-d') : null;
            $course->due_type = 'date';
            $course->due_in_days = null;
        } elseif ($request->type === 'day') {
            $course->due_type = 'day';
            $course->due_in_days = $request->day;
            $course->due_date = null;
        } else {
            $course->due_type = null;
            $course->due_date = null;
            $course->due_in_days = null;
        }

        $course->save();

        return response()->json(['message' => 'Due date updated successfully', 'course' =>  $course]);
    }

    public function changeExpiryDate(Request $request, $id)
    {

        // Define validation rules
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:date,day,0', // Ensures type is either 'date', 'day' or '0' (None)
            'date' => 'nullable|required_if:type,date|date_format:d/m/Y', // Validate date if 'date' type is selected
            'day' => 'nullable|required_if:type,day|integer|min:1', // Validate day if 'day' type is selected
        ], [
            'type.required' => 'The type is required.',
            'type.in' => 'The selected type is invalid.',
            'date.required_if' => 'The expiry date is required when "Date" is selected.',
            'date.date_format' => 'The expiry date must be in the format DD/MM/YYYY.',
            'day.required_if' => 'The number of days is required when "Days" is selected.',
            'day.integer' => 'The number of days must be a valid number.',
            'day.min' => 'The number of days must be at least 1.'
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        if ($request->is_learning_path) {
            $course = LearningPathCourse::where('learning_path_id', $request->learning_path_id)->where('course_id', $id)->first();
        } else {
            $course = Course::findOrFail($id);
        }

        // Check if course exists
        if (!$course) {
            return response()->json([
                'errors' => ['type' => ['Course not found.']]
            ], 422);
        }
        if ($request->type === 'date') {
        $date = \DateTime::createFromFormat('d/m/Y', $request->date);
            $course->expiry_date = $date ? $date->format('Y-m-d') : null;
            $course->expiry_date_type = 'date';
            $course->expiry_in_days = null;
        } elseif ($request->type === 'day') {
            $course->expiry_date_type = 'day';
            $course->expiry_in_days = $request->day;
            $course->expiry_date = null;
        } else {
            $course->expiry_date_type = null;
            $course->expiry_date = null;
            $course->expiry_in_days = null;
        }

        $course->save();

        return response()->json(['message' => 'Expiry date updated successfully', 'course' =>  $course]);
    }


    /**
     * Display the specified resource.
     *
     * @param Request $request The incoming HTTP request
     * @param Course $course The course to display
     * @return \Illuminate\Http\Response
     */
    public function course_activity(Request $request,  $course_id)
    {
        $course = Course::withTrashed()->where('id', $course_id)->first();
        $data['page_title'] = $course->title;
        $data['course'] = $course;
        $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))
            ->pluck('user_id')->toArray();
        $contractors = User::externalContractors()->pluck('id')->toArray();
        $allowedLearnerIds = array_merge($allowedLearnerIds, $contractors);
        $data['allowedLearnerIds'] = $allowedLearnerIds;

        $data['allowedGroupIds'] = Auth::user()->group_managers->pluck('id')->toArray();

        $data['progress'] = CourseEnrollment::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })
            ->selectRaw("
                        SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS completed,
                        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS in_progress,
                        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS not_started,
                        ROUND(AVG(CASE WHEN status = 3 THEN quiz_score END), 0) AS completed_avg_percentage
                    ")
            ->where('course_id', $course->id)
            ->withTrashed()
            ->first();

        $scormQuery = ScormSession::when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
            $q->whereIn('user_id', $allowedLearnerIds);
        })->where('course_id', $course->id);
        $data['progress']->total_scorm_time = $scormQuery->sum('session_time');


        if ($request->ajax()) {
            $query = ScormSession::where('course_id', $course->id)
                //filters
                ->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
                    $q->whereIn('user_id', $allowedLearnerIds);
                })
                ->when($request->date_range && $request->date_range != 'all', function ($query) use ($request) {
                    $query->where('scorm_sessions.created_at', '>=', now()->subDays($request->date_range));
                })
                ->when($request->group_ids, function ($query) use ($request) {
                    $userIds = DB::table('group_users')
                        ->whereIn('group_id', $request->group_ids)
                        ->pluck('user_id');

                    $query->whereIn('user_id', $userIds);
                })
                ->when($request->learner_ids, function ($query) use ($request) {
                    $query->whereIn('user_id', $request->learner_ids);
                });


            // Get total count **after filters applied**
            $filteredCount = $query->count();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('user.name', function ($query) {
                    return "<div class='brand-div'>
                            <div class='brand-icon'><img src=" . getProfileImage($query->user->profile_path, $query->user->name) . " alt=''></div>
                            <div class='brand-info table-hed-title'>
                                <h6><a href=" . route('learners.show', $query->user->id) . "  class='text-link-unline'>" . htmlspecialchars($query->user->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                            </div>" . ($query->user->status == 0 ? "<div class='table-sm-btn round-border-btn darkgraybg'>Inactive</div>" : "") .
                        "</div>";
                })
                ->addColumn('learner_type', function ($query) {
                    return $query->user->learner_type_text;
                })
                ->addColumn('company', function ($query) {
                    return $query->user->company ?? '';
                })
                ->addColumn('course.title', function ($query) {
                    return "<a class='text-link-unline' href=\"" . route('course.show', $query->course_id) . "\">" . $query->course->title . "</a>" . ($query->course->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "");
                    // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
                })
                ->addColumn('lesson', function ($query) {
                    return $query->course->lesson;
                    // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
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
                    };
                    return $status . '</div>';
                })
                ->addColumn('completion_status', function ($query) {
                    return $query->status_display;
                })
                ->addColumn('completion_2', function ($query) {
                    return $query->status_display;
                })
                ->addColumn('quiz', function ($query) {
                    return $query->quiz ?? '';
                })
                ->orderColumn('quiz', function ($query, $direction) {
                    $query->orderBy('score', $direction);
                })

                ->addColumn('date', function ($query) {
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
        return view('course.activity', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request The incoming HTTP request
     * @param Course $course The course to display
     * @return \Illuminate\Http\Response
     */
    public function course_group(Request $request, Course $course)
    {
        $data['page_title'] = $course->title;
        $data['course'] = $course;

        $enrollments = CourseEnrollment::where('course_id', $course->id);
        $data['progress'] = (object) [
            'completed' => (clone $enrollments)->where('status', 3)->count(),
            'in_progress' => (clone $enrollments)->where('status', 2)->count(),
            'not_started' => (clone $enrollments)->where('status', 1)->count(),
            'total_scorm_time' => (int) ScormSession::where('course_id', $course->id)->sum('session_time'),
        ];


        return view('course.group', $data);
    }


    public function removeCoverImage($id)
    {
        $course = Course::findOrFail($id);

        if ($course->cover_image_media_id) {
            // Delete the image file from the server (optional)
            // Storage::delete($course->cover_image_media?->image_path);

            // Remove the cover image reference from the database
            $course->cover_image_media_id = null;
            $course->save();

            return response()->json(['message' => 'Cover image deleted successfully.']);
        }

        return response()->json(['message' => 'No cover image found.'], 404);
    }

    /**
     * Upgrade the specified course with a new SCORM file version.
     *
     * This method processes the uploaded SCORM file, generates a new course URL,
     * updates the course details, and increments the version number for the course.
     * If the SCORM file is not compatible or an error occurs, the transaction is
     * rolled back and an error response is returned.
     *
     * @param Request $request The incoming HTTP request containing the SCORM file
     * @param Course $course The course to be upgraded
     * @return \Illuminate\Http\JsonResponse JSON response indicating success or failure
     */

    public function upgradeCourse(Request $request, Course $course)
    {

        try {

            DB::beginTransaction(); // Start transaction
            // Process uploaded files and course creation

            $old_course_url =  $course->course_url;

            $serverFile = $this->filePathUrl($request->file('SCORM_file'));
            // dd($serverFile['link'], $request->get('host'));
            $result = $this->getScormUrl($serverFile['link'], $request->get('host'));

            if ($result) {
                $course->course_url = $result['url'];
                $course->scorm_title = $result['title'];
                $course->title = $result['title'];
                $course->scorm_version = $result['version'];
                $course->scorm_identifier = $result['identifier'];
                $course->save();

                // Get latest version
                $latestVersion = CourseVersion::where('course_id', $course->id)
                    ->orderByDesc('id') // or order by version if you want strict control
                    ->first();

                // Determine new version number
                $newVersionNumber = $latestVersion
                    ? ((int) $latestVersion->version + 1)
                    : 1;

                // Mark old versions as not latest
                CourseVersion::where('course_id', $course->id)->update(['is_latest' => false]);

                // Create new course version
                $newVersion = CourseVersion::create([
                    'course_id' => $course->id,
                    'version' => $newVersionNumber,
                    'is_latest' => true,
                ]);

                $this->deleteScormFolder($old_course_url);

                DB::commit();

                return response()->json(['message' => 'Course upgraded successfully.', 'redirection_url' => route('course.edit', $course->id)], 200);
            } else {
                DB::rollBack(); // Rollback transaction if SCORM URL generation fails
                return response()->json(['errors' => ['SCORM_file' => 'The uploaded SCORM file is not compatible.']], 422);
                // return response()->json(['message' => trans('File is invalid')], 400);
            }
        } catch (\Throwable $th) {
            // dd($th);
            $message = $th->getMessage() ?: 'Something went wrong.';
            DB::rollBack(); // Rollback transaction if any error occurs
            return response()->json([
                'errors' => ['SCORM_file' => $message]
            ], 422);
            // return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    /**
     * Searches for courses based on the given search string.
     * If the `learning_path_id` parameter is given, it will search
     * within the courses of that learning path.
     * If not, it will search across all courses.
     * The search is case-insensitive and will return only active courses.
     * The response will be a JSON array of course objects.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function searchCourses(Request $request)
    {
        $search = $request->input('search');
        $courses = collect();
        if ($search) {
            if ($request->learning_path_id) {
                $exclude_ids = DB::table('learning_path_courses')
                    ->where('learning_path_id', $request->learning_path_id)
                    ->pluck('course_id');
                // Search within a specific learning path
                $courses = Course::whereNotIn('id', $exclude_ids)
                    ->where('title', 'like', '%' . $search . '%')
                    ->where('status', 1) // assuming 'status = 1' means active
                    ->get();
            } else {
                // General search across all courses
                $courses = Course::where('title', 'like', '%' . $search . '%')
                    ->where('status', 1) // assuming 'status = 1' means active
                    ->get();
            }
        }
        return response()->json($courses);
    }


    /**
     * Toggles the certificate status of a course and updates the certificate ID accordingly.
     * If the certificate status is turned off, the certificate ID is set to null.
     * If the certificate status is turned on, the default certificate ID is set.
     * Returns a JSON response with a success message, the new certificate ID, and the certificate name.
     * If the course is not found, returns a 404 JSON response with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function changeCertificateStatus(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        if ($course) {
            $course->certificate_status = $request->certificate_status; // Toggle certificate status
            $certificate = CertificateSettings::default()->first();
            if ($request->certificate_status == 0) {
                $course->certificate_id = null;
            } else {
                $course->certificate_id = $certificate->id;
            }

            $course->save();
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

    /**
     * Set the certificate for a course.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function setCertificate(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $certificate = CertificateSettings::find($request->certificate_id);
        if ($course) {
            $course->certificate_id = $request->certificate_id;
            $course->save();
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

    public function isDeletable(Request $request, Course $course)
    {
        $learnersCount = $course->learners->count();
        $learning_paths_count = LearningPath::whereIn('id', LearningPathCourse::where('course_id', $course->id)->pluck('learning_path_id'))->count();
        $categories_count = $course->categories->count();
        $scormCount = ScormSession::where('course_id', $course->id)->count();
        $groups = GroupEnrollment::with('group')->where('course_id', $course->id)->get();

        if ($learnersCount > 0 || $learning_paths_count > 0 || $categories_count > 0 || $scormCount > 0 || $groups->count() > 0) {
            $htmlMessage = "<div><div>There are {$learnersCount} Learner(s) and {$learning_paths_count} Learning Path(s) present in this Course.";
            $restrictionDetails = [];

            if ($categories_count > 0) {
                $category_names = $course->categories->pluck('title')->toArray();
                $restrictionDetails['Categories'] = $category_names;
            }

            if ($learning_paths_count > 0) {
                $learning_path_names = LearningPath::whereIn('id', LearningPathCourse::where('course_id', $course->id)->pluck('learning_path_id'))->pluck('title')->toArray();
                $restrictionDetails['Learning Paths'] = $learning_path_names;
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

            if ($scormCount > 0) {
                $notes[] = 'There are some activities associated with learners in this course. As a result, you can no longer delete the course you can only Unpublish it.';
            }

            if ($categories_count > 0) {
                $notes[] = 'There are some categories associated with this course.';
            }

            if ($learning_paths_count > 0) {
                $notes[] = 'There are some learning paths associated with this course.';
            }

            if ($groups->count() > 0) {
                $notes[] = 'There are some groups associated with this course.';
            }

            if (!empty($notes)) {
                $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> ';
                $htmlMessage .= implode(' ', $notes);
                $htmlMessage .= '</p></div>';
            }

            $htmlMessage .= "</div></div>";
            if ($scormCount > 0) {
                // IF there is any activity, course is not deletable
                return response()->json([
                    'is_deletable' => false,
                    'message' => $htmlMessage,
                ]);
            } else {
                return response()->json([
                    'is_deletable' => true,
                    'message' => $htmlMessage,
                ]);
            }
        }

        return response()->json([
            'is_deletable' => true,
            'message' => 'Are you sure you want to permanently delete this course? This action cannot be undone.',
        ]);
    }

    public function deactive(Request $request, Course $course)
    {
        $course->update(['publish' => 0]);

        return response()->json([
            'message' => 'Course has been successfully set to unpublished.',
        ]);
    }


    // GET Route
    public function showImportForm()
    {
        $page_title = 'Import Courses';
        return view('course.import', compact('page_title'));
    }

    public function importCourses(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ], [
            'file.required' => 'The file field is required.',
            'file.mimes' => 'The file must be a CSV or TXT file.',
            'file.max' => 'The file may not be greater than ' . config('custom.max_file_size') . 'MB.',
        ]);

        $category = Category::create([
            'title' => 'Articulate Courses',
            'description' => 'Category for Articulate courses imported from CSV',
            'type' => 0, // 1 = course
            'icon' => category_type_default_icon(0),
            'status' => 1,
            'created_by' => 1,
        ]);

        try {
            Excel::import(new CoursesImport($category->id), $request->file('file'));
            return response()->json(['message' => 'Courses imported successfully!']);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
            }
            return response()->json(['errors' => $errorMessages], 422);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['message' => 'An error occurred while importing courses. Please try again.'], 500);
        }
    }
}
