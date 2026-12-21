<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\TrainingLocation;
use App\Models\TrainingSchedule;
use Yajra\DataTables\DataTables;

class TrainingLocationController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->all_site);
        $data['page_title'] = 'Class Locations/Rooms';
        $data['learner'] = auth()->user();
        $data['primary_room'] = TrainingLocation::where('is_primary', 1)->where('status', 1)->get();

        if ($request->ajax()) {
            $query = TrainingLocation::with(['creator'])->latest()
                ->when($request->filled('primary_location_id'), function ($q) use ($request) {
                    if ($request->primary_location_id != null && $request->primary_location_id != 'all') {
                        $q->where('primary_location_id', $request->primary_location_id);
                    }
                })
                ->when($request->all_site == 1, function ($q) {
                    $q->where('is_primary', 1);
                })
                ->get();
            $filteredCount = $query->count();
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('creator.name', function ($row) {
                    return $row->creator->name ?? 'Unknown';
                })
                ->addColumn('action', function ($row) {
                    $edit_btn = '<a href="javascript:void(0)"  data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                    $delete_btn = '<form action="' . route('rooms.destroy', $row->id) . '" method="post" class="delete-form">'
                        . csrf_field() . method_field('DELETE') . '
                        <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deleteRoom" data-id="' . $row->id . '">' . __('Delete') . '
                        </button>
                    </form>';
                    $action_btn = '<div class="action_btn">';

                    $action_btn .= $edit_btn;
                    $action_btn .= $delete_btn;

                    return $action_btn . '</div>';
                })
                ->addColumn('capacity', function ($row) {
                    return $row->capacity ? $row->capacity : '-';
                })
                ->editColumn('primary_location_id', function ($row) {
                    return $row->parentLocation->title ?? '-';
                })
                 ->editColumn('mine_location', function ($row) {
                    return $row->mine_location ?? '-';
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
        return view('training_location_or_room_manage.index', $data);
    }

    public function store(Request $request)
    {
        $rooms = TrainingLocation::Create([
            'is_primary' => $request->is_primary,
            'primary_location_id' => $request->primary_location_id ?? null,
            'title' => $request->title,
            'description' => $request->description,
            'mine_location' => $request->mine_location,
            'capacity' => $request->capacity,
            'status' => $request->status,
            'created_by' => auth()->user()->id,
        ]);
        return response()->json(['success' => true, 'message' => 'Room added successfully']);
    }

    public function edit($id)
    {
        $room = TrainingLocation::findOrFail($id);
        return response()->json($room);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $room = TrainingLocation::findOrFail($id);
        $room->update([
            /* 'is_primary' => $request->is_primary, */
            'primary_location_id' => $request->primary_location_id ?? null,
            'title' => $request->title,
            'description' => $request->description,
            'mine_location' => $request->mine_location,
            'capacity' => $request->capacity,
            'status' => $request->status,
        ]);
        return response()->json(['success' => true, 'message' => 'Room updated successfully']);
    }

    public function isDeletable($id)
    {
        $restrictionDetails = [];
        $training_schedule_ids = TrainingSchedule::where('room_id', $id)->pluck('id')->toArray();
        $training_count = count($training_schedule_ids);

        if ($training_count > 0) {
            $location = TrainingLocation::findorfail($id);
            $restrictionDetails['location_title'] = $location->title;
        }

        if (!empty($restrictionDetails)) {
            $isOrAre = ($training_count == 1) ? 'is' : 'are';
            $trainingWord = ($training_count == 1) ? 'training' : 'trainings';

            $htmlMessage  = '<div><p>There ' . $isOrAre . ' <b>' . $training_count . '</b> ' . $trainingWord . ' using the <b>' . $restrictionDetails['location_title'] . '</b> Room.</p>';
            $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> There ' . $isOrAre . ' ' . $trainingWord . ' using this Room. As a result, you can no longer delete it — you can only inactivate it.</p></div></div>';

            return response()->json([
                'is_deletable' => false,
                'message' => $htmlMessage
            ]);
        } else {
            $htmlMessage = 'You want to remove this Room? Once removed, it cannot be recovered.';
            return response()->json([
                'is_deletable' => true,
                'message' => $htmlMessage
            ]);
        }
    }

    public function deactive($id)
    {
        $room = TrainingLocation::findorfail($id);
        if (!$room) {
            return response()->json(['success' => false, 'msg' => 'Room not found'], 404);
        }
        $room->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'Room Status Deactivated']);
    }

    public function destroy($id)
    {
        $room = TrainingLocation::findOrFail($id);
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
