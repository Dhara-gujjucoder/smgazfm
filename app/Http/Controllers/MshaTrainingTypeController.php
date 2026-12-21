<?php

namespace App\Http\Controllers;

use App\Models\MshaFormSelectedTrainingType;
use App\Models\MshaTrainingType;
use App\Models\MSHACheckboxField;
use App\Models\ScheduleTemplateMshaChecklistField;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class MshaTrainingTypeController extends Controller
{
    public function index(Request $request)
    {
        $data['page_title'] = 'MSHA Training Types';
        $data['learner'] = auth()->user();

        if ($request->ajax()) {
            $records = MshaTrainingType::orderBy('id', 'desc')->get();
            $filteredCount = $records->count();

            return DataTables::of($records)
                ->addIndexColumn()
                ->editColumn('title', function ($row) {
                    return htmlspecialchars($row->title, ENT_QUOTES, 'UTF-8');
                })
                ->editColumn('status', function ($row) {
                    return $row->status
                        ? '<div class="table-sm-btn round-border-btn greenbg">Active</div>'
                        : '<div class="table-sm-btn round-border-btn redbg">Inactive</div>';
                })
                ->addColumn('action', function ($row) {
                    $edit_btn = '<a href="javascript:void(0)" data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                    $delete_btn = '';
                    if (!$row->is_new_task && !$row->is_other) {
                        $delete_btn = '<form action="' . route('msha_training_type.destroy', $row->id) . '" method="post" class="delete-form mb-0">'
                            . csrf_field() . method_field('DELETE')
                            . '<button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deleteRecord" data-id="' . $row->id . '">' . __('Delete') . '
                            </button></form>';
                    }

                    $msha_btn = '<button type="button" class="btn btn-outline-warning btn-sm table-sm-btn msha-checklist-btn"
                        data-id="' . $row->id . '">' . __('MSHA Form Checklist') . '</button>';

                    return '<div class="action_btn">' . $edit_btn . $delete_btn . $msha_btn . '</div>';
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('msha_training_type.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([    
            'title' => 'required|string|max:255|unique:msha_training_types,title',
            'status' => 'required|in:0,1',
        ], [
            'title.required' => 'Title is required.',
            'title.unique' => 'This MSHA Training Type title already exists.',
        ]);

        MshaTrainingType::create([
            'title'       => $request->title,
            'status'      => $request->status,
            'is_other'    => $request->input('is_other', 0),
            'is_new_task' => $request->input('is_new_task', 0),
        ]);

        return response()->json(['success' => true, 'message' => 'MSHA Training Type added successfully']);
    }

    public function edit(MshaTrainingType $mshaTrainingType)
    {
        return response()->json($mshaTrainingType);
    }

    public function update(Request $request, MshaTrainingType $mshaTrainingType)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:msha_training_types,title,' . $mshaTrainingType->id,
            'status' => 'required|in:0,1',
        ], [
            'title.required' => 'Title is required.',
            'title.unique' => 'This MSHA Training Type title already exists.',
        ]);

        $mshaTrainingType->update([
            'title'       => $request->title,
            'status'      => $request->status,
            'is_other'    => $request->input('is_other', 0),
            'is_new_task' => $request->input('is_new_task', 0),
        ]);

        return response()->json(['success' => true, 'message' => 'MSHA Training Type updated successfully']);
    }

    public function destroy(MshaTrainingType $mshaTrainingType)
    {
        $inUse = MshaFormSelectedTrainingType::where('msha_training_type_id', $mshaTrainingType->id)->exists()
            || ScheduleTemplateMshaChecklistField::where('msha_training_type_id', $mshaTrainingType->id)->exists();

        if ($inUse) {
            $mshaTrainingType->update(['status' => 0]);
            return response()->json(['success' => true, 'auto_inactivated' => true, 'message' => '"' . $mshaTrainingType->title . '" is in use and has been automatically marked as Inactive.']);
        }

        $mshaTrainingType->delete();
        return response()->json(['success' => true, 'auto_inactivated' => false, 'message' => 'MSHA Training Type deleted successfully.']);
    }

    public function isDeletable($id)
    {
        $type = MshaTrainingType::findOrFail($id);

        $usedInForms     = MshaFormSelectedTrainingType::where('msha_training_type_id', $id)->exists();
        $usedInTemplates = ScheduleTemplateMshaChecklistField::where('msha_training_type_id', $id)->exists();
        $inUse           = $usedInForms || $usedInTemplates;

        if ($inUse) {
            $sources = [];
            if ($usedInForms)     $sources[] = 'MSHA Forms';
            if ($usedInTemplates) $sources[] = 'MSHA Form Checklists';

            $htmlMessage  = '<div><p>The training type <b>' . $type->title . '</b> is currently in use in: <b>' . implode(', ', $sources) . '</b>.</p>';
            $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> This item cannot be deleted because it is referenced by existing records. It will be automatically marked as <b>Inactive</b> so it is no longer available for new selections.</p></div></div>';

            return response()->json(['is_deletable' => false, 'message' => $htmlMessage]);
        }

        return response()->json([
            'is_deletable' => true,
            'message'      => 'Are you sure you want to delete <b>' . $type->title . '</b>? Once removed, it cannot be recovered.',
        ]);
    }

    public function deactive($id)
    {
        $type = MshaTrainingType::findOrFail($id);
        $type->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'MSHA Training Type deactivated']);
    }

    // ── MSHA Checklist ────────────────────────────────────────────────────────

    public function mshaChecklistFields($id)
    {
        MshaTrainingType::findOrFail($id);

        $fields = MSHACheckboxField::orderBy('field')->orderBy('title')->get();
        $savedSelectedIds = ScheduleTemplateMshaChecklistField::where('msha_training_type_id', $id)
            ->pluck('msha_checkbox_field_id')
            ->toArray();
        $lockedOtherIds = MSHACheckboxField::lockedOtherCheckboxIds();
        return response()->json([
            'success'          => true,
            'fields'           => $fields,
            'saved_selected_ids' => array_values($savedSelectedIds),
            'selected_ids'     => array_values($savedSelectedIds),
            'locked_other_ids' => $lockedOtherIds,
            'field_options'    => MSHACheckboxField::field_options(),
        ]);
    }

    public function saveMshaChecklistFields(Request $request, $id)
    {
        MshaTrainingType::findOrFail($id);

        $checkboxIds = array_filter($request->input('msha_checkbox_field_ids', []));
        $checkboxIds = array_values(array_unique(array_merge($checkboxIds, MSHACheckboxField::lockedOtherCheckboxIds())));

        ScheduleTemplateMshaChecklistField::where('msha_training_type_id', $id)->delete();

        foreach ($checkboxIds as $checkboxId) {
            if (MSHACheckboxField::where('id', $checkboxId)->exists()) {
                ScheduleTemplateMshaChecklistField::create([
                    'msha_training_type_id'   => $id,
                    'msha_checkbox_field_id'  => $checkboxId,
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'MSHA Form Checklist saved successfully']);
    }

    public function storeMshaChecklistField(Request $request, $id)
    {
        MshaTrainingType::findOrFail($id);

        $field = MSHACheckboxField::create([
            'field'           => $request->field,
            'title'           => $request->title,
            'status'          => $request->status ?? 1,
            'is_prechecked'   => $request->is_prechecked ?? 0,
            'is_training_type' => 1,
        ]);

        ScheduleTemplateMshaChecklistField::create([
            'msha_training_type_id'  => $id,
            'msha_checkbox_field_id' => $field->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Checklist field added successfully',
            'field'   => $field,
        ]);
    }
}
