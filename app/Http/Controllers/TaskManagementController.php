<?php

namespace App\Http\Controllers;

use App\Models\ApprovedTrainingReceivedTask;
use Illuminate\Http\Request;
use App\Models\TaskManagement;
use Yajra\DataTables\DataTables;
use App\Models\TaskTrainingCertificate;

class TaskManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // if (!auth()->user()->hasRole('super_admin')) {
        //     return redirect()->route('admin.dashboard');
        // }
        // dd($request->all());
        $data['page_title'] = 'Task Management';
        $tasks = TaskManagement::orderBy('id', 'desc')
                ->when($request->taskcategoryid && $request->taskcategoryid != 'all', function ($q) use ($request) {
                    $q->where('task_category_id', $request->taskcategoryid);
                });
        $data['category'] = TaskManagement::where('is_parent', 1)->get();

        if ($request->ajax()) {
            return DataTables::of($tasks)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $edit_btn = '<a href="javascript:void(0)"  data-id="' . $row->id . '"
                            class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';
                    $delete_btn = '<form action="' . route('task_management.destroy', $row->id) . '" method="post" class="delete-form">'
                        . csrf_field() . method_field('DELETE') . '
                            <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deleteUser" data-id="' . $row->id . '">' . __('Delete') . '
                            </button>
                        </form>';
                    $action_btn = '<div class="action_btn">';
                    $action_btn .= $edit_btn;
                    $action_btn .= $delete_btn;

                    return $action_btn . '</div>';
                })
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->editColumn('task_category_id', function ($row){
                    return $row->category->title ?? ' ';
                })
                ->filterColumn('task_category_id', function($query, $keyword) {
                    $query->whereHas('category', function($q) use ($keyword) {
                        $q->where('title', 'like', "%{$keyword}%");
                    });
                })

                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('task_management.index', $data);
    }

    public function checkTitle(Request $request)
    {
        $title = $request->title;
        $id = $request->id;

        $query = TaskManagement::where('title', $title);

        if ($id) {
            $query->where('id', '!=', $id); // ignore current record in edit
        }

        return response()->json(!$query->exists());
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $task = TaskManagement::create($request->except('_token', '_method', 'task_id'));
        return response()->json(['success' => true, 'message' => 'Task added successfully']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TaskManagement $taskManagement)
    {
        $task = TaskManagement::find($taskManagement->id);
        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TaskManagement $taskManagement)
    {
        TaskManagement::where('id', $taskManagement->id)->update($request->except('_token', '_method', 'task_id'));
        return response()->json(['success' => true, 'message' => 'Task updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TaskManagement $taskManagement)
    {
        TaskManagement::where('id', $taskManagement->id)->delete();
        return redirect()->route('task_management.index')->with('success', 'Task deleted successfully');
    }


    public function isDeletable($id)
    {
        $taskId = $id;
        $certificate_count = TaskTrainingCertificate::where('task_id', $taskId)
            ->count();

        $msha_certificate_count = ApprovedTrainingReceivedTask::where('task', $taskId)
            ->count();

        $all_count = $certificate_count + $msha_certificate_count;

        if ($all_count > 0) {
            $htmlMessage = '
            <div>
                <p>
                    The following training certificates are linked to this task:
                </p>
                <ul>
                    <li>Task Training Certificates: <b>' . $certificate_count . '</b></li>
                    <li>MSHA Training Certificates: <b>' . $msha_certificate_count . '</b></li>
                </ul>
                <p>
                    <strong>Total Number of Training Certificates Associated with This Task: ' . $all_count . '</strong>
                </p>
                <div><ul>';

            $htmlMessage .= '</ul></div>
            <div class="note-box mx-auto-note">
                <p><b>Note:</b> This task is already used in the system. You cannot delete it. You may only inactivate it.</p>
            </div>
        </div>';

            return response()->json([
                'is_deletable' => false,
                'message' => $htmlMessage,
            ]);
        }

        return response()->json([
            'is_deletable' => true,
            'message' => 'You want to remove this Task? Once removed, it cannot be recovered.'
        ]);
    }

    public function deactive($id)
    {
        $task = TaskManagement::find($id);
        if (!$task) {
            return response()->json(['success' => false, 'msg' => 'Task not found'], 404);
        }
        $task->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'Task Status Inactivated']);
    }
}
