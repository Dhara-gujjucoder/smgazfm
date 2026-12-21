<?php

namespace App\Services;

use App\Models\User;
use App\Models\Group;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CourseDataTableService
{

    /**
     * Build DataTable for Course.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $includeDeleted
     * @return \Yajra\DataTables\DataTables
     */
    public function get(Request $request, $includeDeleted = 0)
    {
   
        $query = $includeDeleted
            ? Course::withTrashed()
            : Course::query();

        $groups = Group::whereIn('id', Auth::user()->group_managers->pluck('id'))->with('categories')->get();
        $category_ids = $groups->pluck('categories')->flatten()->pluck('id')->unique()->toArray();
        $data = $query->when(auth()->user()->hasRole('manager'), function ($q) use ($category_ids) {
            $q->whereHas('categories', function ($q) use ($category_ids) {
                $q->whereIn('category_id', $category_ids);
            });
        })->with(['creator'])->withCount(['learners as learners_count' => function ($query) {
            $query->where('users.status', 1);
        }]);

        if ($request->category_ids) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories_master.id', $request->category_ids);
            });
        }

        // Get total count **after filters applied**
        $filteredCount = $data->count();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="course-row-checkbox course-checkbox" value="' . $row->id . '">';
            })
            ->addColumn('creator.name', function ($row) {
                return $row->creator->name ?? 'Unknown'; // Display total courses count
            })
            ->addColumn('learners_count', function ($row) {
                return $row->learners_count; // Display total learners count
            })
            ->addColumn('categories', function ($row) {
                $categories = $row->categories?->map(fn($c) => $c->title . category_type_suffix($c->type)) ?? collect();

                if ($categories->count() > 2) {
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
            ->editColumn('title', function ($row) {
                return "<a class='text-link-unline' href=\"" . route('course.show', $row->id) . "\">" . $row->title . "</a>". ($row->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "");
                // return "<a href=\"" . route('scorm.course.users', $query->course->id) . "\">" . $query->course->title . "</a>";
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y');
            })
            ->editColumn('updated_at', function ($row) {
                return $row->updated_at->format('d M Y');
            })
            // based on publish status
            ->editColumn('status', function ($row) {
                return $row->publish ? '<div class="table-sm-btn round-border-btn badge-btn greenbg"> Publish </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Unpublish </div>';
            })
            ->orderColumn('learners_count', function ($query, $order) {
                $query->orderBy('learners_count', $order);
            })
            ->addColumn('action', function ($row) {

                $view_report = '&nbsp;<a href="' . route('course.show', $row->id) . '"
                class="btn btn-outline-warning btn-sm table-sm-btn blackbg "
                data-id="' . $row->id . '" data-name="' . $row->name . '"
                data-status="' . $row->status . '">View Report</a>';
                $edit_btn = '&nbsp;<a href="' . route('course.edit', $row->id) . '"
                class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg "
                data-id="' . $row->id . '" data-name="' . $row->name . '"
                data-status="' . $row->status . '">Edit</a>';


                $delete_btn = '<form action="' . route('course.destroy', $row->id) . '" method="post" class="delete-course-form course-delete-btn" data-id="' . $row->id . '">'
                    . csrf_field()
                    . method_field('DELETE')
                    . '<button class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg" data-id="' . $row->id . '" type="button">Delete</button>'
                    . '</form>';


                // $delete_btn  = '&nbsp;<button
                // class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg "
                // data-id="' . $row->id . '">Delete</button>';
                $enroll_course =  '&nbsp;<button
                class="btn btn-outline-info enroll-btn btn-sm table-sm-btn bg-info "
                data-course-id="' . $row->id . '">Enroll</button>';

                $is_public = (bool) $row->is_public;
                $visibility_label = $is_public ? 'Make Private' : 'Make Public';
                $toggle_visibility_btn = '&nbsp;<button
                class="btn btn-outline-secondary btn-sm table-sm-btn toggle-visibility-btn ' . ($is_public ? 'graybg' : 'greenbg') . '"
                data-id="' . $row->id . '"
                data-is-public="' . ($is_public ? '1' : '0') . '">' . $visibility_label . '</button>';

                $action_btn = '';

                // Check if logged-in user is ID 1
                (Auth::user()->can('edit course')) ? $action_btn .= $enroll_course : '';

                (Auth::user()->can('view report')) ? $action_btn .= $view_report : '';
                (Auth::user()->can('edit course') && ($row->getRawOriginal('status') == 1)) ? $action_btn .= $edit_btn : '';
                (Auth::user()->can('edit course')) ? $action_btn .= $toggle_visibility_btn : '';

                (Auth::user()->can('delete course')) ? $action_btn .= $delete_btn : '';
                return $action_btn;
            })
            ->with('filteredCount', $filteredCount)
            ->rawColumns(['action', 'status', 'title', 'categories', 'checkbox'])
            ->make(true);
    }
}
