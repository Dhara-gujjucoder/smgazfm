<?php

namespace App\Services;

use App\Models\User;
use App\Models\Group;
use App\Models\Course;
use App\Models\GroupUser;
use App\Models\LearningPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class LearningPathTableService
{
    public function get(Request $request)
    {
        // $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))->pluck('user_id')->toArray();
        $groups = Group::whereIn('id', Auth::user()->group_managers->pluck('id'))->with('categories')->get();
        $category_ids = $groups->pluck('categories')->flatten()->pluck('id')->unique()->toArray();
        $data = LearningPath::with(['creator'])
            ->when(auth()->user()->hasRole('manager'), function ($q) use ($category_ids) {
                $q->whereHas('categories', function ($q) use ($category_ids) {
                    $q->whereIn('category_id', $category_ids);
                });
            })
            // ->whereHas('enrollments', function ($q) use ($allowedLearnerIds) {
            //     $q->when(auth()->user()->hasRole('manager'), function ($query) use ($allowedLearnerIds) {
            //         $query->whereIn('user_id', $allowedLearnerIds);
            //     });
            // })
            ->withCount(['learners'])->withTrashed();
        // Get total count **after filters applied**
        $filteredCount = $data->count();
        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('publish_status', function ($row) {
                return $row->publish_status ? '<div class="table-sm-btn round-border-btn greenbg"> Publish </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Unpublish </div>';
            })
            ->addColumn('learners_count', function ($row) {
                return $row->learners_count; // Display total learners count
            })
            ->editColumn('title', function ($row) {
                return "<a class='text-link-unline' href=\"" . route('learning-path.show', $row->id) . "\">" . $row->title . "</a>" . ($row->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : "");
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y');
            })

            ->orderColumn('learners_count', function ($query, $order) {
                $query->orderBy('learners_count', $order);
            })
            ->addColumn('action', function ($row) {

                $view_report = '&nbsp;<a href="' . route('learning-path.show', $row->id) . '"
                class="btn btn-outline-warning btn-sm table-sm-btn blackbg "
                data-id="' . $row->id . '" data-name="' . $row->name . '"
                data-status="' . $row->status . '">View Report</a>';
                $edit_btn = '&nbsp;<a href="' . route('learning-path.edit', $row->id) . '"
                class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg "
                data-id="' . $row->id . '" data-name="' . $row->name . '"
                data-status="' . $row->status . '">Edit</a>';
                $delete_btn  = '&nbsp;<button
                class="deleteGroup btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg "
                data-id="' . $row->id . '">Delete</button>';

                return $view_report . $edit_btn . $delete_btn;
            })
            ->rawColumns(['title', 'publish_status', 'status', 'action'])
            ->make(true);
    }
}
