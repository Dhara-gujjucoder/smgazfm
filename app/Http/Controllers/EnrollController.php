<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Course;
use App\Models\GroupUser;
use App\Models\LearningPath;
use Illuminate\Http\Request;
use App\Models\GroupEnrollment;
use App\Models\CourseEnrollment;
use App\Traits\LearningPathTrait;
use App\Models\LearningPathCourse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\LearningPathEnrollment;
use Yajra\DataTables\Facades\DataTables;
use App\Jobs\SendTrainingAssignedMailJob;

class EnrollController extends Controller
{
    use LearningPathTrait;

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'learner_id'   => 'required|array',
            'learner_id.*' => 'required|exists:users,id', // Ensure each learner_id exists
            'course_id' => 'required|exists:courses,id',
        ]);
        $mail_data = [];
        $users = [];
        foreach ($request->learner_id as $key => $value) {

            CourseEnrollment::updateOrCreate(
                [
                    'user_id' => $value,
                    'course_id' => $request->course_id,
                ],
                [
                    'created_by' => auth()->id(),
                ]
            );

            $mail_data[] = [
                'user_id' => $value,
                'course_id' => $request->course_id,
                'note' => false, // If the enrollment was just created, no note needed
                'type' => 'course' // Type of enrollment is set to Course because of the email template used
            ];

            $users[] = ['user_id' => $value];
        }
        //Queue the job to send emails
        SendTrainingAssignedMailJob::dispatch($mail_data);
        //Notification
        $course = Course::where('id', $request->course_id)->first();
        sendRoleBasedNotification(
            2,
            7,
            [
                'createdby' => auth()->user()->name,
                'coursename' => $course->title
            ],
            'course.learn:' . $request->course_id,
            [],
            $users
        );

        return response()->json(['message' => 'User enrolled successfully!']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store_via_group(Request $request)
    {
        $request->validate([
            'enroll_group_id'   => 'required|array',
            'enroll_group_id.*' => 'required|exists:groups,id',
            'course_id'         => 'required|exists:courses,id',
        ], [
            'enroll_group_id.required' => 'Please select atleast one Group'
        ]);

        foreach ($request->enroll_group_id as $groupId) {
            $groupUsers = GroupUser::where('group_id', $groupId)->get();

            if ($groupUsers->isEmpty()) {
                return response()->json([
                    'errors' => [
                        'enroll_group_id' => ["Selected Group has no users."],
                    ],
                ], 422);
            } else {
                GroupEnrollment::firstOrCreate(
                    [
                        'course_id' => $request->course_id,
                        'group_id' => $groupId,
                    ],
                    [
                        'created_by'   => auth()->id(),
                    ]
                );
                $mail_data = [];
                $users = [];
                foreach ($groupUsers as $groupUser) {
                    $enrollment = CourseEnrollment::firstOrCreate(
                        [
                            'user_id'   => $groupUser->user_id,
                            'course_id' => $request->course_id,
                        ],
                        [
                            'created_by'   => auth()->id(),
                            'via_group'    => 1,
                            'via_group_id' => $groupId,
                        ]
                    );
                    $mail_data[] = [
                        'user_id'   => $groupUser->user_id,
                        'course_id' => $request->course_id,
                        'note'      => !$enrollment->wasRecentlyCreated, // If the enrollment was just created, no note needed
                        'type'      => 'course', // Type of enrollment is set to Course because of the email template used
                    ];

                    if ($enrollment->wasRecentlyCreated) {
                        $users[] = ['user_id' => $groupUser->user_id];
                    }
                }

                if ($users) {
                    //Queue the job to send emails
                    SendTrainingAssignedMailJob::dispatch($mail_data);
                    $course = Course::where('id', $request->course_id)->first();
                    sendRoleBasedNotification(
                        2,
                        7,
                        [
                            'createdby' => auth()->user()->name,
                            'coursename' => $course->title
                        ],
                        'course.learn:' . $request->course_id,
                        [],
                        $users
                    );
                }
            }
        }

        return response()->json(['message' => 'Groups enrolled successfully!']);
    }


    public function store_via_learning_path(Request $request)
    {

        if ($request->is_group == 1) {
            $request->validate([
                'enroll_group_id'   => 'required|array',
                'enroll_group_id.*' => 'required|exists:groups,id',
                'learning_path_id' => 'required|exists:learning_paths,id',
            ], [
                'enroll_group_id.required' => 'Please select atleast one Group'
            ]);
        } else {
            $request->validate([
                'learner_id'   => 'required|array',
                'learner_id.*' => 'required|exists:users,id', // Ensure each learner_id exists
                'learning_path_id' => 'required|exists:learning_paths,id',
            ], [
                'learner_id.required' => 'Please select atleast one Learner'
            ]);
        }

        $learningPath = LearningPath::findOrFail($request->learning_path_id);
        $learners = [];

        try {
            //code...
            if ($request->is_group == 1) {
                // Handle group-based learners as shown before
                $learners = collect();

                foreach ($request->enroll_group_id as $groupId) {
                    $users = GroupUser::where('group_id', $groupId)->pluck('user_id');
                    if ($users->isEmpty()) {
                        return response()->json([
                            'errors' => [
                                'enroll_group_id' => ["Selected Group has no users."],
                            ],
                        ], 422);
                    } else {
                        GroupEnrollment::firstOrCreate(
                            [
                                'learning_path_id' => $request->learning_path_id,
                                'group_id' => $groupId,
                            ],
                            [
                                'created_by'   => auth()->id(),
                            ]
                        );

                        $users = GroupUser::where('group_id', $groupId)->pluck('user_id');
                        foreach ($users as $userId) {
                            $learners->push([
                                'user_id' => $userId,
                                'group_id' => $groupId,
                            ]);
                        }
                    }
                }

                if ($learners->isEmpty()) {
                    return response()->json([
                        'errors' => [
                            'enroll_group_id' => ["Selected Group has no users."],
                        ],
                    ], 422);
                }
            } else {
                // Handle individual learners
                $learners = collect();

                foreach ($request->learner_id as $userId) {
                    $learners->push([
                        'user_id' => $userId,
                        'group_id' => null, // no group
                    ]);
                }
            }

            $this->enroll_learners_in_learning_path($learners, $request->learning_path_id);

            return response()->json(['success' => true, 'message' => 'User enrolled successfully!']);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }

    public function getEnrolledGroup($course_id, $type = 'course')
    {

        $groups = GroupEnrollment::when(auth()->user()->hasRole('manager'), function ($query) {
            $managedGroups = Auth::user()->group_managers->pluck('id')->toArray();
            $query->whereIn('group_id', $managedGroups);
        })
            ->when($type === 'learning_path', function ($query) use ($course_id) {
                return $query->where('learning_path_id', $course_id);
            })
            ->when($type === 'course', function ($query) use ($course_id) {
                return $query->where('course_id', $course_id);
            });

        $filteredCount = $groups->count();
        // dd($groups->get() );
        return DataTables::of($groups)
            ->addIndexColumn()
            ->addColumn('action', function ($row) use ($course_id, $type) {
                if ($type === 'learning_path') {
                    $route = route('learning-path.enrolled.group.remove', ['learning_path_id' => $course_id, 'group_id' => $row->group_id]);
                } else {
                    $route = route('course.enrolled.group.remove', ['course_id' => $course_id, 'group_id' => $row->group_id]);
                }
                // $delete_btn = '&nbsp;<form action="' . route('users.destroy', $row->id) . '" method="post">' . csrf_field() . method_field('DELETE') . '<button type="submit" class="btn btn-outline-danger btn-sm"
                // onclick="return confirm(`' . __('Do you want to delete this admin?') . '`);"><i class="bi bi-trash-fill"></i> ' . __('Delete') . '</button></form>';

                // $delete_btn  = '<button
                //                         class="deleteGroup btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg "
                //                         data-id="' . $row->id . '">Delete</button>';

                $show_btn = '<a href="' . route('groups.show_learners', $row->group_id) . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn blackbg"></i> ' . __('Show Learners') . '</a>';

                $delete_btn = '&nbsp;<form action="' .  $route . '" method="post" class="delete-form" data-id="' . $row->group_id . '">'
                    . csrf_field() . method_field('DELETE') . '
                <button type="button" class="btn btn-outline-danger btn-sm deleteGroup table-sm-btn redbg">
                     ' . __('Delete') . '
                </button>
            </form>';


                $action_btn = '<div class="action_btn">';

                // Show delete button
                (Auth::user()->can('show learners group')) ? $action_btn .= $show_btn : '';
                (Auth::user()->can('delete group')) ? $action_btn .= $delete_btn : '';

                return $action_btn . '</div>';
            })

            ->addColumn('group.name', function ($row) {
                return $row->group->name; // Display total courses count
            })
            ->addColumn('learners_count', function ($row) {
                return  $row->group->learners->count(); // Display total courses count
            })
            ->addColumn('enrollments_count', function ($row) {
                return 0; // $row->enrollments_count; // Display total courses count
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y');
            })
            ->editColumn('status', function ($row) {
                return $row->status ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
            })
            ->filterColumn('groups', function ($query, $keyword) {
                $query->whereHas('groups', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%$keyword%");
                });
            })
            // ->filterColumn('learners_count', function ($query, $keyword) {
            //     $query->whereHas('courses', function ($q) use ($keyword) {
            //         $q->where('name', 'LIKE', "%$keyword%");
            //     });
            // })
            // ->orderColumn('courses_count', function ($query, $direction) {
            //     $query->orderBy(
            //         DB::raw('(SELECT COUNT(*) FROM group_users WHERE group_users.user_id = users.id)'),
            //         $direction
            //     );
            // })
            ->with('filteredCount', $filteredCount)
            ->rawColumns(['action', 'status'])
            ->make(true);
    }


    public function getEnrolledLearner($id, $type = 'course')
    {
        if ($type === 'learning_path') {

            $courseIds = LearningPathCourse::where('learning_path_id', $id)
                ->pluck('course_id');

            $data = LearningPathEnrollment::where('learning_path_id', $id)->when(auth()->user()->hasRole('manager'), function ($query) {
                $userIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id')->toArray())->pluck('user_id')->toArray();
                $query->whereIn('user_id', $userIds);
            })
                ->whereHas('user', function ($q) {
                    $q->where('status', 1);
                })
                ->with([
                    'user',
                ]);
        } else {
            $data = CourseEnrollment::select('course_enrollments.*')->when(auth()->user()->hasRole('manager'), function ($query) {
                $userIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id')->toArray())->pluck('user_id')->toArray();
                $query->whereIn('user_id', $userIds);
            })

                ->where('course_id', $id)
                ->whereHas('user', function ($q) {
                    $q->where('status', 1);
                })
                ->with(['course', 'user'])->where('learning_path_id', null);
            // dd($data->get());
        }

        // Get total count **after filters applied**
        $filteredCount = $data->count();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) use ($type) {
                if ($type === 'learning_path') {
                    $route = route('learning-path.enrolled.learner.remove', ['learning_path_id' => $row->learning_path_id, 'user_id' => $row->user_id]);
                } else {
                    $route = route('course.enrolled.learner.remove', ['course_id' => $row->course_id, 'user_id' => $row->user_id]);
                }
                $delete_btn = '&nbsp;<form action="' . $route . '" method="post" class="delete-form" data-id="' . $row->id . '">'
                    . csrf_field() . method_field('DELETE') . '
                <button type="button" class="btn btn-outline-danger btn-sm deleteLearner table-sm-btn redbg">
                     ' . __('Delete') . '
                </button>
            </form>';
                $action_btn = '<div class="action_btn">';

                // Show delete button
                (Auth::user()->can('delete learner')) ? $action_btn .= $delete_btn : '';

                return $action_btn . '</div>';
            })
            ->editColumn('user.name', function ($query) {
                if ($query->user) {

                    return "<div class='brand-div'>
                                <div class='brand-icon'><img src=" . getProfileImage($query->user?->profile_path, $query->user?->name) . " alt=''></div>
                                <div class='brand-info table-hed-title'>
                                    <h6><a href=" . route('learners.show', $query->user->id) . "  class='text-link-unline'>" . htmlspecialchars($query->user->name, ENT_QUOTES, 'UTF-8') . "</a>" . (($query->via_self) ? ' <i class="ti ti-user-check" data-bs-toggle="tooltip" data-bs-placement="top" title="Self Enrolled"></i>' : '') . (($query->via_group_id) ? ' <i class="ti ti-user-check" data-bs-toggle="tooltip" data-bs-placement="top" title="Via Group"></i>' : '') . "</h6>
                                </div>
                            </div>";
                } else {
                    return "";
                }
            })
            ->editColumn('user.email', function ($query) {
                return $query->user?->email ?? '';
            })
            ->editColumn('updated_at', function ($row) {
                return $row->updated_at ? $row->updated_at->format('d M Y') : '';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y') : '';
            })

            ->editColumn('status', function ($row) {
                return $row->statusBadge();
            })

            ->with('filteredCount', $filteredCount) // Pass filtered count to the response
            ->rawColumns(['action', 'status', 'user.name', 'details', 'quiz'])
            ->make(true);
    }

    public function removeGroup(string $course_id, string $group_id)
    {
        $group =  Group::where('id', $group_id)->get()->first();

        foreach ($group->learners as $key => $value) {
            CourseEnrollment::where('user_id', $value->id)->where('course_id', $course_id)
                ->where('via_group_id', $group_id)->delete();
        }
        GroupEnrollment::where('group_id', $group_id)->where('course_id', $course_id)->delete();
        return response()->json(['message' => 'Group removed successfully!']);
    }

    public function removeLearner(string $course_id, string $learner_id)
    {
        CourseEnrollment::where('user_id', $learner_id)->where('course_id', $course_id)->delete();
        return response()->json(['message' => 'Learner removed successfully!']);
    }

    public function learningPathRemoveLearner(string $learning_path_id, string $learner_id)
    {
        LearningPathEnrollment::where('user_id', $learner_id)->where('learning_path_id', $learning_path_id)->delete();
        // CourseEnrollment::where('user_id', $learner_id)->where('learning_path_id', $learning_path_id)->delete();

        return response()->json(['message' => 'Learner removed successfully!']);
    }

    public function learningPathRemoveGroup(string $learning_path_id, string $group_id)
    {
        $group =  Group::where('id', $group_id)->get()->first();
        GroupEnrollment::where('group_id', $group_id)->where('learning_path_id', $learning_path_id)->delete();
        foreach ($group->learners as $key => $value) {
            LearningPathEnrollment::where('user_id', $value->id)->where('via_group_id', $group_id)
                ->where('learning_path_id', $learning_path_id)->delete();
            CourseEnrollment::where('user_id', $value->id)->where('via_group_id', $group_id)
                ->where('learning_path_id', $learning_path_id)->delete();
        }

        return response()->json(['message' => 'Group removed successfully!']);
    }
}
