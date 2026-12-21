<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\TrainingLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $data['page_title'] = 'Departments';
        $data['primary_room'] = TrainingLocation::where('is_primary', 1)->where('status', 1)->get();

        if ($request->ajax()) {
            $query = Department::query()
                ->latest()
                ->when($request->filled('primary_location_id'), function ($q) use ($request) {
                    if ($request->primary_location_id != null && $request->primary_location_id != 'all') {
                        $q->where('primary_location_id', $request->primary_location_id);
                    }
                });
            $filteredCount = $query->count();
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('created_by', function ($row) {
                    return $row->creator->name ?? '-';
                })
                ->addColumn('action', function ($row) {
                    $edit_btn = '&nbsp;<a href="javascript:void(0)"  data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                    $delete_btn = '<form action="' . route('rooms.destroy', $row->id) . '" method="post" class="delete-form">'
                        . csrf_field() . method_field('DELETE') . '
                        <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deleteDepartment" data-id="' . $row->id . '">
                            <i class="bi bi-trash-fill"></i> ' . __('Delete') . '
                        </button>
                    </form>';

                    $action_btn = '<div class="action_btn">';
                    $action_btn .= $edit_btn;
                    $action_btn .= $delete_btn;

                    return $action_btn . '</div>';
                })
                ->editColumn('primary_location_id', function ($row) {
                    return $row->parentLocation->title ?? '-';
                })
                ->editColumn('description', function ($row) {
                    return $row->description ? Str::limit($row->description, 70) : '';
                })
                ->editColumn('status', function ($row) {
                    return $row->status ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('department.index', $data);
    }

    public function store(Request $request)
    {
        $rooms = Department::Create([
            'primary_location_id' => $request->primary_location_id ?? null,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'created_by' => auth()->user()->id,
        ]);
        return response()->json(['success' => true, 'message' => 'Department added successfully']);
    }

    public function edit($id)
    {
        $room = Department::findOrFail($id);
        return response()->json($room);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $room = Department::findOrFail($id);
        $room->update([
            'primary_location_id' => $request->primary_location_id ?? null,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ]);
        return response()->json(['success' => true, 'message' => 'Department updated successfully']);
    }

    public function isDeletable($id)
    {
        // Example logic (you can customize)
        $hasRelation = false; // replace with real check

        if ($hasRelation) {
            return response()->json([
                'is_deletable' => false,
                'message' => 'This Department is already in use. You can only inactivate it.'
            ]);
        }

        return response()->json([
            'is_deletable' => true,
            'message' => 'You want to remove this Department? Once removed, it cannot be recovered.'
        ]);
    }

    public function deactive($id)
    {
        $room = Department::findorfail($id);
        if (!$room) {
            return response()->json(['success' => false, 'message' => 'Department not found'], 404);
        }
        $room->update(['status' => 0]);
        return response()->json(['success' => true, 'message' => 'Department Status Deactivated']);
    }

    public function destroy($id)
    {
        $room = Department::findOrFail($id);
        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'Department deleted successfully'
        ]);

        // return redirect()->route('department.index')->with('success', 'Department deleted successfully.');
    }
}
