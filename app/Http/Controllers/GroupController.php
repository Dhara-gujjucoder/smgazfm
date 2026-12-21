<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryConnection;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Group;
use App\Models\GroupEnrollment;
use App\Models\GroupManager;
use App\Models\GroupUser;
use App\Models\LearningPath;
use App\Models\LearningPathEnrollment;
use App\Models\NotificationMaster;
use App\Models\ScormSession;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\GroupDataTableService;
use App\Services\LearningPathTableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Throwable;
use Yajra\DataTables\Facades\DataTables;


class GroupController extends Controller
{

    public function index(Request $request, GroupDataTableService $dataTableService)
    {
        if ($request->ajax()) {
            return $dataTableService->get($request);
        }
        $data['groups'] = Group::all();
        $data['learner'] = User::find(auth()->id());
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

        $data['page_title'] = 'Groups';
        return view('groups.index', $data);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:groups,name|max:255',
            'status' => 'boolean',
            // 'category_id' => 'required',
        ], [
            'name.required' => 'The Name field is required',
            'name.max' => 'Maximum length is 255 characters.',
            // 'category_id' => 'Please select a Category'
        ]);
        $group = Group::create(array_merge($request->all(), ['created_by' => auth()->id()]));

        //store and update categories for the group
        foreach ((array) $request->category_id as $categoryId) {
            CategoryConnection::updateOrCreate(
                [
                    'ref_id'      => $group->id,
                    'category_id' => $categoryId,
                    'ref_type'    => 2, // 4 = learning path
                ],
                [
                    'updated_at'  => now(),
                ]
            );
        }

        //Notification
        sendRoleBasedNotification(
            1,
            3,
            [
                'createdby' => auth()->user()->name,
                'groupname' => $request->name
            ],
            'groups.index'
        );
        return response()->json(['success' => true, 'msg' => 'Group created successfully']);
    }

    public function edit(Group $group)
    {
        $group->load('categories');
        return response()->json($group);
    }

    /**
     * Display the specified group details based on the request tab and ID.
     *
     * If the request is made via AJAX and a specific tab is selected, it returns
     * a DataTable of users associated with the group ID. Each tab represents a subset
     * of data such as 'learners', 'activity', or 'courses'. The DataTable includes
     * an 'action' column with a button to remove a user from the group.
     *
     * @param Request $request The HTTP request instance.
     * @param int $id The ID of the group to display.
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */

    public function show(Request $request, $id)
    {
        $data['group'] = Group::find($id);
        $userIds = GroupUser::where('group_id', $id)->pluck('user_id');

        // Get courses where those users are enrolled
        $data['courses'] = \App\Models\Course::whereHas('enrollments', function ($query) use ($userIds) {
            $query->whereIn('user_id', $userIds)->whereNull('learning_path_id');
        })->distinct()->withTrashed()->get();

        // Get courses where those users are enrolled
        $data['learning_paths'] = \App\Models\LearningPath::whereHas('enrollments', function ($query) use ($userIds) {
            $query->whereIn('user_id', $userIds);
        })->distinct()->withTrashed()->get();


        $data['progress'] = CourseEnrollment::select('status')
            ->where('via_group_id', $id)
            ->selectRaw('COUNT(DISTINCT user_id) as learners')
            ->selectRaw('COUNT(DISTINCT course_id) as courses')
            ->groupBy('status')
            ->get();
        $course_ids = $data['courses']->pluck('id')->toArray();

        // get total scorm time of all courses in learning path
        $data['total_scorm_time'] = ScormSession::whereIn('course_id', $course_ids)
            ->whereIn('user_id', $userIds)
            ->sum('session_time');

        if ($request->ajax()) {

            if ($request->tab == 'activity') {

                $query = ScormSession::with('course')->whereIn('user_id', $userIds)
                    ->whereHas('course_enrollment', function ($q) use ($id) {
                        $q->where('via_group_id', $id);
                    })
                    ->when($request->date_range && $request->date_range != 'all', function ($query) use ($request) {
                        $query->where('scorm_sessions.created_at', '>=', now()->subDays($request->date_range));
                    })
                    ->when($request->has('course_ids'), function ($q) use ($request) {
                        $q->whereIn('course_id', $request->course_ids);
                    })
                    ->when($request->has('learner_ids'), function ($q) use ($request) {
                        $q->whereIn('user_id', $request->learner_ids);
                    });

                return DataTables::of($query)
                    ->editColumn('user_id', function ($row) {
                        return "<div class='brand-div'>
                            <div class='brand-icon'><img src=" . getProfileImage($row->user->profile_path, $row->user->name) . " alt=''></div>
                            <div class='brand-info table-hed-title'>
                                <h6><a href=" . route('learners.show', $row->user->id) . "  class='text-link-unline'>" . htmlspecialchars($row->user->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                            </div>" .
                            ($row->user->status == 0 ? "<div class='table-sm-btn round-border-btn darkgraybg'>Inactive</div>" : "") .
                            "</div>";
                    })
                    ->addColumn('learner_type', function ($row) {
                        return $row->user->learner_type_text;
                    })
                    ->addColumn('company', function ($row) {
                        return $row->user->company ?? '';
                    })
                    ->addColumn('course.title', function ($row) {
                        return "<a class='text-link-unline' href=\"" . route('course.show', $row->course_id) . "\">" . $row->course->title . "</a>" . ($row->course->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "") .
                            ($row->course->publish == 0 ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : "");
                        // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
                    })
                    ->addColumn('lesson', function ($row) {
                        return $row->course->lesson ?? ''; // Display total lessons count
                    })
                    ->addColumn('duration', function ($row) {
                        return convertSecondsToHuman($row->session_time);
                    })
                    ->editColumn('created_at', function ($row) {
                        return $row->created_at->format('Y-m-d H:i:s'); // Format the date as needed
                    })
                    ->addColumn('quiz', function ($query) {
                        return $query->quiz ?? '';
                    })
                    ->orderColumn('quiz', function ($query, $direction) {
                        $query->orderBy('score', $direction);
                    })
                    ->addColumn('action', function ($user) use ($id) {
                        return '<button
                                    class="btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg "
                                    data-id="' . $id . '" data-user-id = "' . $user->id . '">Remove</button>';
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
                    ->editColumn('completion_status', function ($query) {
                        return $query->status_display;
                    })
                    ->filterColumn('user_id', function ($query, $keyword) {
                        $query->whereHas('user', function ($q) use ($keyword) {
                            $q->where('name', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('course.title', function ($query, $keyword) {
                        $query->whereHas('course', function ($q) use ($keyword) {
                            $q->where('title', 'like', "%{$keyword}%");
                        });
                    })
                    ->rawColumns(['user_id', 'course.title', 'action', 'quiz', 'completion'])
                    ->make(true);
            }
            if ($request->tab == 'learners') {

                $userIds = GroupUser::where('group_id', $id)->pluck('user_id');
                $query =  User::whereIn('id', $userIds)->withTrashed()
                    ->when($request->has('learner_ids'), function ($q) use ($request) {
                        $q->whereIn('id', $request->learner_ids);
                    });

                return DataTables::of($query)
                    ->editColumn('name', function ($row) {
                        return "<div class='brand-div'>
                            <div class='brand-icon'><img src=" . getProfileImage($row->profile_path, $row->name) . " alt=''></div>
                            <div class='brand-info table-hed-title'>
                                <h6><a href=" . route('learners.show', $row->id) . "  class='text-link-unline'>" . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                            </div>" .
                            ($row->status == 0 ? "<div class='table-sm-btn round-border-btn darkgraybg'>Inactive</div>" : "") .
                            "</div>";
                    })
                    ->addColumn('learner_type', function ($row) {
                        return $row->learner_type_text ?? '';
                    })
                    ->addColumn('company', function ($row) {
                        return $row->company  ?? '';
                    })
                    ->addColumn('course_count', function ($row) {
                        return $row->enrollments->count() ?? 0; // Display total courses count
                    })
                    ->addColumn('last_active', function ($row) {
                        return optional($row->last_scorm_session)->created_at
                            ? $row->last_scorm_session->created_at->format('d M Y, h:i A')
                            : ''; // or 0 if you prefer
                    })
                    ->addColumn('details', function ($row) {
                        $courses = $row->enrollments()->withTrashed()->get();
                        if ($courses->isEmpty()) {
                            return ''; // No button if there are no SCORM sessions
                        }

                        $course_enrollment = $row;
                        $user_id = $row->id;
                        // Render the Blade view for the accordion content
                        return view('groups.report.session_details', compact('courses', 'course_enrollment', 'user_id'))->render();
                    })
                    ->rawColumns(['name', 'action', 'details'])
                    ->make(true);
            }
            if ($request->tab == 'courses') {

                $userIds = GroupUser::where('group_id', $id)->pluck('user_id')->all();
                $query = Course::whereHas('enrollments', function ($q) use ($id) {
                    $q->where('via_group_id', $id)->whereNull('learning_path_id');
                })->when($request->has('course_ids'), function ($q) use ($request) {
                    $q->whereIn('id', $request->course_ids);
                })->withTrashed();


                return DataTables::of($query)
                    ->editColumn('title', function ($row) {
                        return "<a class='text-link-unline' href=\"" . route('course.show', $row->id) . "\">" . $row->title . "</a>" . ($row->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "") . ($row->publish == 0 ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : "");
                        // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
                    })
                    ->addColumn('completed_percentage', function ($row) use ($userIds) {
                        return $row->getCompletedPercentageForUsers($userIds) ?? 0; // Display total courses count
                    })
                    ->addColumn('average_duration', function ($row) use ($userIds) {
                        // dump($row->id);
                        return $row->getAvgDurationForUsers($userIds) ?? 0; // Display total courses count
                    })
                    ->addColumn('details', function ($row) use ($userIds) {
                        $learners = $row->enrollments()->withTrashed()->whereIn('user_id', $userIds)->get();
                        if ($learners->isEmpty()) {
                            return ''; // No button if there are no SCORM sessions
                        }

                        $course = $row;
                        // Render the Blade view for the accordion content
                        return view('groups.report.learner_details', compact('learners', 'course'))->render();
                    })
                    ->rawColumns(['title', 'action', 'details'])
                    ->make(true);
            }
            if ($request->tab == 'learning_path') {

                // $query = GroupEnrollment::with(['learningPath', 'learningPath.creator'])->where('group_id', $id)->whereNotNull('learning_path_id');
                //    dd($query);
                $query = LearningPath::with('creator')->whereHas('enrollments', function ($q) use ($id) {
                    $q->where('via_group_id', $id);
                });


                return DataTables::of($query)
                    ->editColumn('title', function ($row) {
                        return "<a class='text-link-unline' href=\"" . route('course.show', $row->id) . "\">" . $row->title . "</a>" . ($row->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "") . ($row->publish_status == 0 ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : "");
                    })
                    ->addColumn('courses_count', function ($row) {
                        return $row->courses->count();
                    })
                    ->editColumn('created_at', function ($row) {
                        return $row->created_at->format('Y-m-d H:i:s'); // Format the date as needed
                    })
                    ->filterColumn('creator.name', function ($query, $keyword) {
                        $query->whereHas('creator', function ($q) use ($keyword) {
                            $q->where('name', 'like', '%' . $keyword . '%');
                        });
                    })
                    ->rawColumns(['title'])
                    ->make(true);
            }
        }
        $data['id'] = $id;
        $data['page_title'] = $data['group']->name;
        $data['tab'] =  $request->tab ?? 'activity';
        return view('groups.show', $data);
    }

    /**
     * Update the specified group in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Group $group)
    {
        // $request->validate(['name' => 'required|unique:groups,name|max:255,' . $group->id, 'status' => 'boolean']
        $request->validate([
            'name' => 'required|unique:groups,name,' . $group->id . ',id|max:255',
            'status' => 'boolean',
            // 'category_id' => 'required',
        ], [
            'name.required' => 'The Name field is required',
            'name.max' => 'Maximum length is 255 characters.',
            // 'category_id' => 'Please select a Category'
        ]);
        $group->update($request->all());


        //store and update categories for the path
        foreach ((array) $request->category_id as $categoryId) {
            CategoryConnection::updateOrCreate(
                [
                    'ref_id'      => $group->id,
                    'category_id' => $categoryId,
                    'ref_type'    => 2, // 4 = learning path
                ],
                [
                    'updated_at'  => now(),
                ]
            );
        }

        // Step 2: Remove the ones not in request
        CategoryConnection::where('ref_id', $group->id)
            ->where('ref_type', 2)
            ->whereNotIn('category_id', (array) $request->category_id)
            ->delete();

        return response()->json(['success' => true, 'msg' => 'Group updated successfully']);
    }

    public function destroy(Group $group)
    {
        try {
            DB::beginTransaction();
            GroupEnrollment::where('group_id', $group->id)->forceDelete();
            GroupManager::where('group_id', $group->id)->delete();
            GroupUser::where('group_id', $group->id)->delete();
            $course_enrollments = CourseEnrollment::where('via_group_id', $group->id)->get();
            foreach ($course_enrollments as $enrollment) {
                $enrollment->via_group  = null;
                $enrollment->via_group_id = null;
                $enrollment->save();
            }
            $learning_path_enrollments = LearningPathEnrollment::where('via_group_id', $group->id)->get();
            foreach ($learning_path_enrollments as $enrollment) {
                $enrollment->via_group_id = null;
                $enrollment->save();
            }
            CategoryConnection::where('ref_id', $group->id)->where('ref_type', 2)->delete();
            $group->delete();
            DB::commit();
            return response()->json(['success' => true, 'msg' => 'Group deleted successfully']);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'msg' => 'Failed to delete the group. Please try again.']);
        }
    }

    public function searchGroups(Request $request)
    {
        $search = $request->input('search');
        $groups = collect();
        $exclude_ids = array();
        if ($search) {

            if ($request->type == 'course' && $request->has('course_id')) {
                $exclude_ids = GroupEnrollment::where('course_id', $request->course_id)->pluck('group_id')->toArray();
            }

            if ($request->type == 'learning_path' && $request->has('learning_path_id')) {
                $exclude_ids =  CourseEnrollment::whereNotNull('via_group_id')->where('learning_path_id', $request->learning_path_id)
                    ->distinct()
                    ->pluck('via_group_id')->toArray();
            }

            $groups = Group::when(auth()->user()->hasRole('manager'), function ($query) {
                $query->whereIn('id', Auth::user()->group_managers->pluck('id')->toArray());
            })->where('name', 'like', '%' . $search . '%')
                ->whereNotIn('id', $exclude_ids)
                ->where('status', 1) // assuming 'status = 1' means active
                ->withCount('learners')
                ->get();
        }
        return response()->json($groups);
    }

    public function deactive($id)
    {
        $group = Group::find($id);
        if (!$group) {
            return response()->json(['success' => false, 'msg' => 'Group not found'], 404);
        }
        $group->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'Group Status Deactivated']);
    }

    public function show_learners(Request $request, $id)
    {
        $group = Group::find($id);

        if ($request->ajax()) {
            $userIds = GroupUser::where('group_id', $id)->pluck('user_id');
            $query = User::whereIn('id', $userIds)->where('status', 1);
            return DataTables::of($query)
                ->addColumn('action', function ($user) use ($id) {
                    return '<button
                                class="btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg "
                                data-id="' . $id . '" data-user-id = "' . $user->id . '">Remove</button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        $data['id'] = $id;
        $data['page_title'] = $group->name;
        $data['existing_members'] = User::whereIn('id', GroupUser::where('group_id', $id)->pluck('user_id'))
            ->select('id', 'name', 'email', 'profile_path')
            ->get()
            ->map(fn($u) => [
                'id'            => $u->id,
                'name'          => $u->name,
                'email'         => $u->email,
                'profile_image' => getProfileImage($u->profile_path, $u->name),
            ]);
        return view('groups.show_learners', $data);
    }

    public function loadLearners(Request $request)
    {
         $search = $request->search;
        $limit  = Config::get('custom.schedule_learners_limit');
        $search = $request->input('search');
        $selected_ids = $request->input('selected_ids');
        // $learners = GroupUser::where('group_id', $id)->with('user')->get();
           $learners = User::role(['learner'])
           ->active()
           ->where('learner_type',1)->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereHas('groups', function ($q) {
                $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
            });
        })
            ->when($selected_ids, function ($query) use ($selected_ids) {
                $query->whereNotIn('id', explode(',', $selected_ids));
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('payroll_id', 'like', '%' . $search . '%')
                        ->orWhere('first_name', 'like', '%' . $search . '%')
                        ->orWhere('last_name', 'like', '%' . $search . '%')
                        ->orWhere('job_title', 'like', '%' . $search . '%');
                });
            })->select(['id', 'name', 'email', 'payroll_id', 'profile_path', 'learner_type'])
            ->orderBy('name')
            ->paginate($limit);

        return response()->json([
            'html' => view('groups.partials.learner-card', [
                'learners' => $learners->items()
            ])->render(),
            'next_page' => $learners->hasMorePages()
        ]);
    }

    public function members(Group $group)
    {
        $members = User::whereIn('id', GroupUser::where('group_id', $group->id)->pluck('user_id'))
            ->select('id', 'name', 'email', 'profile_path', 'learner_type')
            ->get()
            ->map(fn($u) => [
                'id'            => $u->id,
                'name'          => $u->name,
                'email'         => $u->email,
                'profile_image' => getProfileImage($u->profile_path, $u->name),
            ]);

        return response()->json($members);
    }

    public function addUsers(Request $request, Group $group)
    {
        $userIds = $request->input('user_ids', []);
        if (empty($userIds)) {
            return response()->json(['success' => false, 'message' => 'No learners selected.'], 422);
        }

        $existing = GroupUser::where('group_id', $group->id)->whereIn('user_id', $userIds)->pluck('user_id')->toArray();
        $toAdd = array_diff($userIds, $existing);

        foreach ($toAdd as $userId) {
            GroupUser::create(['group_id' => $group->id, 'user_id' => $userId]);
        }

        return response()->json(['success' => true, 'message' => count($toAdd) . ' learner(s) added to the group successfully.']);
    }

    public function removeUser($groupId, $userId)
    {
        GroupUser::where('group_id', $groupId)->where('user_id', $userId)->delete();

        return response()->json([
            'message' => 'Learner removed from group successfully.'
        ]);
    }

    public function isDeletable($id)
    {
        $group = Group::findOrFail($id);

        $learnersCount = $group->learners()->count();
        $enrollmentsCount = $group->enrollments()->count();
        // $all_learners = $group->learners()->pluck('user_id')->toArray();
        // $scormCount = ScormSession::whereIn('user_id', $all_learners)->count();
        $group_managers = GroupManager::with('managers')->where('group_id', $id)->get();

        if ($learnersCount > 0 || $enrollmentsCount > 0 || $group_managers->count() > 0 || $group->categories->count() > 0) {

            $htmlMessage = "<div><div>There are {$learnersCount} Learner(s) and {$enrollmentsCount} enrollment(s) present in this group.";

            $restrictionDetails = [];

            if ($group_managers->count() > 0) {
                $managers_name = $group_managers->pluck('managers.name')->toArray();
                $restrictionDetails['Managers'] = $managers_name;
            }
            if ($group->categories->count() > 0) {
                $category_names = $group->categories->pluck('title')->toArray();
                $restrictionDetails['Categories'] = $category_names;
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
                }

                $htmlMessage .= '</ul></div>';
            }

            $notes = [];

            if ($group_managers->count() > 0) {
                $notes[] = 'There are some managers associated with this group. Deleting the group will permanently unassign these managers.';
            }

            if ($group->categories->count() > 0) {
                $notes[] = 'There are some categories associated with this group.';
            }

            // if ($enrollmentsCount > 0) {
            //     $notes[] = 'There are some activities associated with learners in this group.';
            // }

            // Add note box only if notes exist
            if (!empty($notes)) {
                $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> ';
                $htmlMessage .= implode(' ', $notes);
                $htmlMessage .= '</p></div>';
            }

            $htmlMessage .= "</div></div>";

            return response()->json([
                'is_deletable' => true,
                'message' => $htmlMessage,
            ]);
        } else {

            return response()->json([
                'is_deletable' => true,
                'message' => 'You want to remove this Group? Once removed, it cannot be recovered.'
            ]);
        }
    }
}
