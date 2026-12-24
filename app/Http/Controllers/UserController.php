<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Group;
use App\Models\Course;
use App\Models\Department;
use App\Models\TrainingLocation;
use App\Helpers\helper;
use App\Models\Category;
use App\Models\Document;
use App\Models\GroupUser;
use Illuminate\Support\Str;
use App\Jobs\GeneralCronJob;
use App\Models\GroupManager;
use App\Models\LearningPath;
use App\Models\ScormSession;
use Illuminate\Http\Request;
use App\Models\DocumentComment;
use App\Models\GroupEnrollment;
use App\Models\CourseEnrollment;
use App\Models\UserNotification;
use Yajra\DataTables\DataTables;
use App\Services\SendGridService;
use App\Services\UserRoleConversionService;
use App\Models\CategoryConnection;
use App\Models\NotificationMaster;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\EmailSendNotification;
use App\Models\LearningPathEnrollment;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $sendGrid;
    /**
     * Constructor to initialize the SendGridService
     *
     * @param SendGridService $sendGrid
     */
    public function __construct(SendGridService $sendGrid)
    {
        $this->sendGrid = $sendGrid;
    }
    public function index(Request $request)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            return redirect()->route('admin.dashboard');
        }
        $data['page_title'] = 'Admins';
        $data['roles'] = Role::whereIn('id', [1, 2, 6])->get();
        $data['groups'] = Group::active()->get();
        $data['sites'] = TrainingLocation::where('status', 1)->where('is_primary', 1)->orderBy('title')->get();
        $data['rooms'] = Department::where('status', 1)->orderBy('title')->get();
        if ($request->ajax()) {
            $query = User::with('group_managers')
                ->where('id', '!=', 1)
                ->whereDoesntHave('roles', function ($q) {
                    $q->where('name', 'learner');
                });

            $groupIds = User::parseIdList($request->group_ids);
            if ($groupIds) {
                $query->whereHas('group_managers', function ($q) use ($groupIds) {
                    $q->whereIn('groups.id', $groupIds);
                });
            }

            if (User::parseIdList($request->filter_site)) {
                $query->whereMatchesAnyId('primary_location_id', $request->filter_site);
            }

            if (User::parseIdList($request->filter_room)) {
                $query->whereMatchesAnyId('dept_id', $request->filter_room);
            }

            $data = $query->get();
            $filteredCount = $data->count();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return "<div class='brand-div'>
                                <div class='brand-icon'><img src=" . getProfileImage($row->profile_path, $row->name) . " alt=''></div>
                                <div class='brand-info table-hed-title'>
                                    <h6><a href=" . route('learners.show', $row->id) . " class='text-link-unline d-inline'>" . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                                </div>
                            </div>";
                })
                ->addColumn('action', function ($row) {
                    $show_btn = '<a href="' . route('users.show', $row->id) . '"
                    class="btn btn-outline-info btn-sm"><i class="bi bi-eye-fill"></i> ' . __('Show') . '</a>';
                    if (Auth::id() !== $row->id) {
                        $edit_btn = '&nbsp;<a href="javascript:void(0)"  data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                        // $delete_btn = '&nbsp;<form action="' . route('users.destroy', $row->id) . '" method="post">' . csrf_field() . method_field('DELETE') . '<button type="submit" class="btn btn-outline-danger btn-sm"
                        // onclick="return confirm(`' . __('Do you want to delete this admin?') . '`);"><i class="bi bi-trash-fill"></i> ' . __('Delete') . '</button></form>';

                        $delete_btn = '<form action="' . route('users.destroy', $row->id) . '" method="post" class="delete-form">'
                            . csrf_field() . method_field('DELETE') . '
                        <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deleteUser" data-id="' . $row->id . '">
                            <i class="bi bi-trash-fill"></i> ' . __('Delete') . '
                        </button>
                    </form>';

                        $send_credential = '&nbsp;<a href="javascript:void(0)" data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm send-credential-btn table-sm-btn bluebg send-cred" id="send-cred"> Send Credential</a>';

                        $login_as_user = '&nbsp;<a href="' . route('login.as.user', $row->id) . '"
                        class="btn btn-outline-warning btn-sm table-sm-btn skybg"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Act on behalf of this user">
                        <i class="ti ti-user-share"></i></a>';

                        $move_to_learner = '&nbsp;<a href="javascript:void(0)" data-id="' . $row->id . '"
                        data-name="' . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . '"
                        class="btn btn-outline-warning btn-sm table-sm-btn move-to-learner-btn">Move to Learner</a>';

                        $action_btn = '<div class="action_btn">';
                        // Check if logged-in user is ID 1
                        if (Auth::id() == 1) {
                            // Show edit button for all users
                            //&& ($row->getRawOriginal('status') == 1)
                            (Auth::user()->can('edit-member')) ? $action_btn .= $edit_btn : '';
                        } else {
                            // For other users, hide edit button for the user with ID 1
                            // && ($row->getRawOriginal('status') == 1)
                            if ($row->id != 1) {
                                (Auth::user()->can('edit-member')) ? $action_btn .= $edit_btn : '';
                            }
                        }

                        $delete_notification_btn = '<form action="' . route('admin.notification.delete', $row->id) . '" method="POST" style="display:inline;" class="delete-notification-form">
                                        '. csrf_field() . '
                                        <button type="submit" class="deletenotification btn btn-outline-danger btn-sm deleteAdminNotifications table-sm-btn redbg" data-id="' . $row->id . '">
                                            Clean Notifications
                                        </button>
                                    </form>';

                        // Show delete button if the user is not ID 1

                        (Auth::user()->can('delete-member') && $row->id != 1) ? $action_btn .= $delete_btn : '';
                        (Auth::user()->can('delete-member') && $row->id != 1) ? $action_btn .= $send_credential : '';
                        (Auth::user()->hasRole('super_admin') && $row->id != 1 && !$row->hasRole('super_admin')) ? $action_btn .= $login_as_user : '';
                        (Auth::user()->hasRole('super_admin') && $row->id != 1 && !$row->hasRole('super_admin') && $row->id != Auth::id()) ? $action_btn .= $move_to_learner : '';
                        (Auth::user()->hasRole('super_admin')) ? $action_btn .= $delete_notification_btn : '';
                        return $action_btn . '</div>';
                    }
                })
                // ->addColumn('roles', function ($row) {
                    //     return $row->role_badges;
                // })
                ->addColumn('roles', function ($row) {
                    if ($row->roles->count() > 2) {
                        $firstTwo = $row->roles->pluck('title')->take(2)->implode(', ');
                        $allRoles = e($row->roles->pluck('title')->implode(', '));

                        return $firstTwo .
                            ' <button type="button"
                                class="btn btn-sm btn-outline-primary data-table-popup-button view-all-roles"
                                data-roles="' . $allRoles . '">
                                <i class="ti ti-info-circle"></i>
                            </button>';
                    } else {
                        return $row->roles->pluck('title')->implode(', ');
                    }
                })
                ->addColumn('groups_export', function ($row) {
                    $groups = $row->group_managers->pluck('name')->toArray();
                    $groupLabels = array_map(function ($group) {
                        return  $group;
                    }, $groups);
                    return implode(', ', $groupLabels);
                })
                ->addColumn('groups', function ($row) {
                    $groups = $row->group_managers->pluck('name');

                    if ($groups->count() > 2) {
                        $firstTwo  = $groups->take(2)->map(fn($g) =>  e($g))->implode(', ');
                        $allGroups = e($groups->implode(', ')); // escape for safety

                        return '<div class="tt-groups-data">'.$firstTwo . '
                            <button type="button"
                                    class="btn btn-sm btn-outline-primary data-table-popup-button view-all-groups"
                                    data-groups="' . e($allGroups) . '">
                                    <i class="ti ti-info-circle"></i>
                                </button>
                            </div>';
                    }

                    return '<div class="tt-groups-data">'.$groups->map(fn($g) => e($g))->implode(', ').'</div>';
                })

                ->editColumn('updated_at', function ($row) {
                    return $row->updated_at?->format('d M Y');
                })
                ->editColumn('status', function ($row) {
                    return $row->status ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
                })


                ->with('filteredCount', $filteredCount)
                ->rawColumns(['name', 'action', 'status', 'roles', 'groups'])
                ->make(true);
        }
        return view('admin.index', $data);
    }

    public function notification_delete($id)
    {
        UserNotification::where('created_for', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'All notifications deleted successfully'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
        ]);

        $request->validate([
            'payroll_id' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:255',
            'password' => 'required|min:6|confirmed',
            'groups' => 'required|array|min:1',
            'groups.*' => 'exists:groups,id',
            'primary_location_id' => 'required|array|min:1',
            'primary_location_id.*' => 'integer|exists:training_rooms_management,id',
            'dept_id' => 'required|array|min:1',
            'dept_id.*' => 'integer|exists:departments,id',
        ]);

        $user = User::create([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $request->email,
            'phone' => $request->phone,
            'primary_location_id' => User::implodeIdList($request->primary_location_id),
            'dept_id' => User::implodeIdList($request->dept_id),
            'password' => Hash::make($request->password),
            'profile_path' => $request->hasFile('profile_photo')
                ? storeImage($request->file('profile_photo'), 'user-avatars', 'profile_' . time())
                : null,
            'status' => $request->status,
            'email_verified_at' => Carbon::now(),
            'created_by' => Auth::id(),
        ]);

        // Assigning $request->roles is an array of role names
        $roles = $request->input('role'); // e.g., ['admin', 'editor', 'author']
        $user->syncRoles($roles);

        $user->group_managers()->sync($request->input('groups', []));

        //Notification
        sendRoleBasedNotification(
            1,
            1,
            [
                'createdby' => auth()->user()->name,
                'username' => $request->first_name . ' ' . $request->last_name
            ],
            'users.index',
            [$user->id] // extra exclude IDs
        );
        if (getemailnotification(1)->email_status == 1) {
            try {
                $data = [
                    'name' => $user->name,
                    'email' => $user->email,
                    'password' => $request->password,
                ];
                // Mail::to($user->email)->send(new LearnerRegistrationMail($data));
                $to = $user->email;
                $subject = getemailnotification(1)->email_subject;
                $htmlContent = view('emails.learner_registration', ['data' => $data])->render();
                $response = GeneralCronJob::dispatch($to, $subject, $htmlContent);
                // Log::Info('Email sent to ' . $user->email);
            } catch (\Exception $e) {
                // Log::error('Error sending email to ' . $user->email . ': ' . $e->getMessage());
                return 'Failed to send test email: ' . $e->getMessage();
            }
        }
        return response()->json(['success' => true, 'message' => 'Admin added successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $user = User::with(['roles', 'group_managers'])->find($user->id);
        $payload = $user->toArray();
        $payload['site_ids'] = $user->siteIdList();
        $payload['department_ids'] = $user->departmentIdList();

        return response()->json($payload);
        // return view('admin.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->merge([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
        ]);

        $request->validate([
            'payroll_id' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:255',
            'password' => 'nullable|min:6|confirmed', // Password is optional
            'groups' => 'required|array|min:1',
            'groups.*' => 'exists:groups,id',
            'primary_location_id' => 'required|array|min:1',
            'primary_location_id.*' => 'integer|exists:training_rooms_management,id',
            'dept_id' => 'required|array|min:1',
            'dept_id.*' => 'integer|exists:departments,id',
        ]);

        $updateData = [
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $request->email,
            'phone' => $request->phone,
            'primary_location_id' => User::implodeIdList($request->primary_location_id),
            'dept_id' => User::implodeIdList($request->dept_id),
            'password' => $request->password ? bcrypt($request->password) : $user->password, // ✅ Only update if provided
            'status' => $request->status,
        ];

        if ($request->hasFile('profile_photo')) {
            $existingImagePath = User::where('id', $user->id)->value('profile_path');
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'user-avatars');
            }
            $updateData['profile_path'] = storeImage($request->file('profile_photo'), 'user-avatars', 'profile_' . time());
        }

        $user->update($updateData);
        // Assigning $request->roles is an array of role ids
        $roles = $request->input('role'); // e.g., ['admin', 'editor', 'author']
        $user->syncRoles($roles);
        $user->group_managers()->sync($request->input('groups', []));


        return response()->json(['success' => true, 'message' => 'Admin updated successfully']);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $all_models = [
            Category::class,
            Course::class,
            CourseEnrollment::class,
            DocumentComment::class,
            EmailSendNotification::class,
            Group::class,
            GroupEnrollment::class,
            LearningPath::class,
            LearningPathEnrollment::class,
            User::class,
        ];
        GroupManager::where('user_id', $user->id)->delete();
        UserNotification::where('created_for', $user->id)->orWhere('created_by', $user->id)->delete();

        foreach ($all_models as $model) {
            $model::where('created_by', $user->id)->update(['created_by' => 1]);
        }

        $existingImagePath = User::where('id', $user->id)->value('profile_path');
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'user-avatars');
        }
        $user->forceDelete();
        return redirect()->route('users.index')->with('success', 'Admin deleted successfully.');
    }

    public function checkEmail(Request $request)
    {
        $query = User::where('email', $request->email);

        if ($request->filled('user_id')) {
            $query->where('id', '!=', $request->user_id);
        } elseif ($request->filled('learner_id')) { //The learner_id is used for checking email in the learner module
            $query->where('id', '!=', $request->learner_id);
        }
        $emailExists = $query->exists();

        return response()->json(!$emailExists); // `true` if available, `false` if taken
    }

    public function checkPayrollId(Request $request)
    {
        if (! $request->filled('payroll_id')) {
            return response()->json(true);
        }

        $query = User::where('payroll_id', $request->payroll_id);

        if ($request->filled('user_id')) {
            $query->where('id', '!=', $request->user_id);
        } elseif ($request->filled('learner_id')) { //The learner_id is used for checking email in the learner module
            $query->where('id', '!=', $request->learner_id);
        }
        $payrollIdExists = $query->exists();

        return response()->json(!$payrollIdExists); // `true` if available, `false` if taken
    }

    public function checkoldpassword(Request $request)
    {
        $user = User::find($request->user_id);

        if ($user && Hash::check($request->password, $user->password)) {
            return response()->json(false);
        }

        return response()->json(true);
    }

    public function deleteImage(Request $request)
    {
        $user = User::find($request->user_id);
        $existingImagePath = User::where('id', $user->id)->value('profile_path');
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'user-avatars');
        }
        $user->update(['profile_path' => null]);
        return response()->json(['success' => true, 'message' => 'Profile image deleted successfully']);
    }

    /*public function isDeletable($id)
    {
           $learnerCount = User::where('created_by', $id)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'learner');
                })
                ->count();
            if ($learnerCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has created ' . $learnerCount . ' learner' . ($learnerCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            $groupCount = Group::where('created_by', $id)->count();
            if ($groupCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has created ' . $groupCount . ' group' . ($groupCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            $courseCount = Course::where('created_by', $id)->count();
            if ($courseCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has created ' . $courseCount . ' course' . ($courseCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            $learningPathCount = LearningPath::where('created_by', $id)->count();
            if ($learningPathCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has created ' . $learningPathCount . ' learning path' . ($learningPathCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            $courseEnrollmentCount = CourseEnrollment::withTrashed()->where('created_by', $id)->where('learning_path_id', null)->count();
            if ($courseEnrollmentCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has ' . $courseEnrollmentCount . ' course enrollment' . ($courseEnrollmentCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            $learningPathEnrollmentCount = LearningPathEnrollment::withTrashed()->where('created_by', $id)->count();
            if ($learningPathEnrollmentCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has ' . $learningPathEnrollmentCount . ' learning path enrollment' . ($learningPathEnrollmentCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            $groupEnrollmentCount = GroupEnrollment::withTrashed()->where('created_by', $id)->count();
            if ($groupEnrollmentCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has ' . $groupEnrollmentCount . ' group enrollment' . ($groupEnrollmentCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            $documentsCount = Document::where('created_by', $id)->count();
            if ($documentsCount > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => 'This user has created ' . $documentsCount . ' document' . ($documentsCount === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
                ]);
            }

            return response()->json([
                'is_deletable' => true,
                'message' => 'Nothing Found'
            ]);

    }*/

    public function isDeletable($id)
    {
        /************first section****************/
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

        if ($scormCount > 0) {
            $htmlMessage = '
                <div><div>
                    <p>
                        This user has multiple enrollments. Below is the complete list of their active enrollments
                    </p>';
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
                }
                $htmlMessage .= '</ul></div>';
            }
            $htmlMessage .= '</div>';
            $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> This user has already performed certain activities within the system. As a result, you can no longer delete them you can only inactivate them.</p></div></div>';
            return response()->json([
                'is_deletable' => false,
                'message' => $htmlMessage,
            ]);
        } else {
            // If no activities are found, check all the other enrollments and give information and allow deletion /
            if (!empty($restrictionDetails)) {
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




        /************second section****************/
        $total_records_note = '<p>The following records are associated with this user:</p><ul>';
        $total_records = 0;

        // Define model list and display logic
        $all_models = [
            Category::class => 'Category',
            Course::class => 'Course',
            CourseEnrollment::class => 'Course Enrollment',
            DocumentComment::class => 'Document Comment',
            EmailSendNotification::class => 'Email Notification',
            Group::class => 'Group',
            GroupEnrollment::class => 'Group Enrollment',
            LearningPath::class => 'Learning Path',
            LearningPathEnrollment::class => 'Learning Path Enrollment',
            'learner' => 'Learner',
            'admin_user' => 'Admin User',
        ];

        // Loop through all models
        foreach ($all_models as $model => $label) {
            // Handle special user role cases
            if ($model === 'learner') {
                $query = User::role('learner')->where('created_by', $id);
            } elseif ($model === 'admin_user') {
                $query = User::role(['admin', 'manager', 'super_admin'])->where('created_by', $id);
            } else {
                $query = $model::where('created_by', $id);
            }

            $count = $query->count();
            if ($count <= 0) continue;

            $total_records += $count;
            $total_records_note .= "<li><strong>" . Str::plural($label, $count) . ": ({$count})</strong> ";

            // Fetch names/titles for sublist
            $field = in_array($model, [Category::class, Course::class, LearningPath::class]) ? 'title' : 'name';
            $items = $query->pluck($field)->filter();

            if ($items->isNotEmpty()) {
                $total_records_note .= '<ul class="sub-heading pb-2"><li>' . $items->implode('</li><li>') . '</li></ul>';
            }
            $total_records_note .= '</li>';
        }
        $total_records_note .= '</ul><p>Please review or transfer these records before removing this user.</p>';

        $html_details = '<ul>' . $total_records_note . '</ul>';
        $html_details .= '<div class="note-box mx-auto-note">
            <p><b>Note:</b> This user has already performed certain activities within the system. Deleting this user will assign all their actions to the super admin.</p>
        </div>';

        if ($total_records > 0) {
            return response()->json([
                'is_deletable' => true,
                'message' => $html_details
            ]);
        }

        // die();
        return response()->json(['is_deletable' => true, 'message' => 'You want to remove this User? Once removed, it cannot be recovered.']);
    }


    public function deactive($id)
    {
        $admin = User::find($id);
        if (!$admin) {
            return response()->json(['success' => false, 'msg' => 'Admin not found'], 404);
        }
        $admin->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'Admin Status Deactivated']);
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
            if (getemailnotification(1)->email_status == 1) {
                $to = $user->email;
                $subject = getemailnotification(1)->email_subject ?? 'Default Subject';
                $htmlContent = view('emails.learner_registration', ['data' => $data])->render();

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

    public function moveToLearner(Request $request, $id, UserRoleConversionService $conversionService)
    {
        abort_unless(auth()->user()->hasRole('super_admin'), 403);

        try {
            $user = User::findOrFail($id);
            $learnerType = $request->input('learner_type');
            if ($learnerType === null || $learnerType === '') {
                throw new \InvalidArgumentException('Please select a valid learner type.');
            }

            $message = $conversionService->moveToLearner($user, auth()->user(), (int) $learnerType);

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Failed to move user. Please try again.'], 500);
        }
    }
}
