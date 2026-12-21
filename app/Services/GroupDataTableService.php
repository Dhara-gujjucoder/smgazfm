<?php

namespace App\Services;

use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class GroupDataTableService
{
    public function get(Request $request)
    {
        $data = Group::when(auth()->user()->hasRole('manager'), function ($q) {
                $q->whereIn('id', Auth::user()->group_managers->pluck('id'));
        })->with(['creator'])->withCount(['learners as learners_count' => function ($query) {
            $query->where('users.status', 1);
        }, 'enrollments']);
        
        // $data = User::role('learner')->withCount('courses')
            //     ->when($request->group_ids, function ($q) {
            //         $q->whereHas('groups', function ($q) {
            //             $q->where('groups.id', request('group_ids'));
            //         });
        //});

        // Get total count **after filters applied**
        if($request->category_ids) {
            $data->whereHas('categories', function ($q) use ($request) {
                $q->where('categories_master.id', $request->category_ids);
            });
        }
        
        $filteredCount = $data->count();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {

                $show_learner_btn = '<a href="' . route('groups.show_learners', $row->id) . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn blackbg"></i> ' . __('Show Learners') . '</a>';
                $show_btn = '<a href="' . route('groups.show', $row->id) . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn blackbg"></i> ' . __('View Report') . '</a>';

                $edit_btn = '&nbsp;<button
                                            class="editModal btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg "
                                            data-id="' . $row->id . '" data-name="' . $row->name . '"
                                            data-status="' . $row->status . '">Edit</button>';

                $delete_btn  = '<button class="deleteGroup btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg "
                                            data-id="' . $row->id . '" data-learners_count="' . $row->learners_count . '">Delete</button>';
                $action_btn = '<div class="action_btn">';
                // Check if logged-in user is ID 1
                (Auth::user()->can('show learners group')) ? $action_btn .= $show_learner_btn : '';
                (Auth::user()->can('view report')) ? $action_btn .= $show_btn : '';
                (Auth::user()->can('edit group')) ? $action_btn .= $edit_btn : '';
                // Show delete button if the user is not ID 1
                (Auth::user()->can('delete group')) ? $action_btn .= $delete_btn : '';
                return $action_btn . '</div>';
            })
            ->editColumn('name', function ($row) {
                return "<a class='text-link-unline' href=\"" . route('groups.show', $row->id) . "\">" . $row->name . "</a>";
                // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
            })
            ->addColumn('creator', function ($row) {
                return $row->creator->name ?? 'Unknown'; // Display total courses count
            })
            ->addColumn('learners_count', function ($row) {
                return $row->learners_count; // Display total courses count
            })
            ->addColumn('enrollments_count', function ($row) {
                return $row->enrollments_count; // Display total courses count
            })
            ->addColumn('categories', function ($row) {
                $categories = $row->categories?->map(fn($c) => $c->title . category_type_suffix($c->type)) ?? collect();

                if ($categories->count() > 2) {
                    $firstTwo = $categories->take(2)->implode(', ');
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
            ->filterColumn('learners_count', function ($query, $keyword) {
                $query->having('learners_count', '>=', (int) $keyword);
            })
            ->orderColumn('courses_count', function ($query, $direction) {
                $query->orderBy(
                    DB::raw('(SELECT COUNT(*) FROM group_users WHERE group_users.user_id = users.id)'),
                    $direction
                );
            })
            ->with('filteredCount', $filteredCount) // Pass filtered count to the response
            ->rawColumns(['action', 'status', 'name', 'categories'])
            ->make(true);
    }
}
