<?php

namespace App\Http\Controllers;

use App\Models\CheckedMSHACheckboxField;
use App\Models\MSHACheckboxField;
use App\Models\ScheduleTemplateMshaChecklistField;
use Illuminate\Http\Request;

class MSHACheckboxFieldController extends Controller
{
    public function index(Request $request)
    {
        $data['subjects'] = MSHACheckboxField::latest()->get();
        $data['page_title'] = 'MSHA Form Checklist';
        $data['learner'] = auth()->user();
        if ($request->ajax()) {

            $data = MSHACheckboxField::query()
                ->when($request->filled('field_id') && $request->field_id != 'all', function ($q) use ($request) {
                    $q->where('field', $request->field_id);
                });
            return datatables()
                ->of($data)
                ->addColumn('status', function ($row) {
                    return $row->status
                        ? '<span class="table-sm-btn round-border-btn greenbg">Active</span>'
                        : '<span class="table-sm-btn round-border-btn redbg">Inactive</span>';
                })
                ->addColumn('is_prechecked', function ($row) {
                    return $row->is_prechecked
                        ? '<span class="table-sm-btn round-border-btn greenbg">Yes</span>'
                        : '<span class="table-sm-btn round-border-btn redbg">No</span>';
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = '';
                    $actionBtn .= '<button type="button" class="editBtn table-sm-btn orangebg" data-id="' . $row->id . '">Edit</button>';
                    if ($row->id > 32) {
                        $actionBtn .= '
                        <form action="' . route('msha_checkbox_field.destroy', $row->id) . '" method="POST" class="delete-form d-inline mb-0">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="button" class="deleteBtn table-sm-btn redbg deleteMSHAcheckbox" data-id="' . $row->id . '">
                                Delete
                            </button>
                        </form>';
                    }
                    return $actionBtn;
                })
                ->editColumn('field', function ($row) {
                    $options = $row->field_options();
                    return $options[$row->field] ?? '-';
                })
                ->rawColumns(['status', 'action', 'is_prechecked'])
                ->make(true);
        }
        return view('completed_subjects.index', $data);
    }

    public function store(Request $request)
    {
        // $request->validate([
        //     'field' => 'required',
        //     'title' => 'required|string|max:255',
        //     'status' => 'required'
        // ]);

        MSHACheckboxField::create([
            'field' => $request->field,
            'title' => $request->title,
            'status' => $request->status ?? 1,
            'is_training_type' => $request->is_training_type ?? 0,
        ]);

        return response()->json(['message' => 'Subject created successfully']);
    }

    public function edit($id)
    {
        $subject = MSHACheckboxField::select(
            'id',
            'field',
            'title',
            'status',
            'is_prechecked'
        )->findOrFail($id);

        return response()->json($subject);
    }

    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'field' => 'required',
        //     'title' => 'required',
        //     'status' => 'required'
        // ]);

        $subject = MSHACheckboxField::findOrFail($id);

        $subject->update([
            'field' => $request->field,
            'title' => $request->title,
            'status' => $request->status ?? 1,
            'is_prechecked' => $request->is_prechecked ?? 0
        ]);

        return response()->json(['message' => 'Subject updated successfully']);
    }

    public function destroy($id)
    {
        $field = MSHACheckboxField::findOrFail($id);

        $inUse = CheckedMSHACheckboxField::where('checkbox_id', $id)->exists()
            || ScheduleTemplateMshaChecklistField::where('msha_checkbox_field_id', $id)->exists();

        if ($inUse) {
            $field->update(['status' => 0]);
            return response()->json(['success' => true, 'auto_inactivated' => true, 'message' => '"' . $field->title . '" is in use and has been automatically marked as Inactive.']);
        }

        $field->delete();
        return response()->json(['success' => true, 'auto_inactivated' => false, 'message' => 'Checklist item deleted successfully.']);
    }

    public function deactive($id)
    {
        $mshaCheckboxField = MSHACheckboxField::findorfail($id);
        if (!$mshaCheckboxField) {
            return response()->json(['success' => false, 'msg' => 'MSHA Checkbox Field not found'], 404);
        }
        $mshaCheckboxField->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'MSHA Checkbox Field Status Inactivated']);
    }

    public function isDeletable($id)
    {
        $field = MSHACheckboxField::findOrFail($id);

        $usedInForms     = CheckedMSHACheckboxField::where('checkbox_id', $id)->exists();
        $usedInTemplates = ScheduleTemplateMshaChecklistField::where('msha_checkbox_field_id', $id)->exists();
        $inUse           = $usedInForms || $usedInTemplates;

        if ($inUse) {
            $sources = [];
            if ($usedInForms)     $sources[] = 'MSHA Forms';
            if ($usedInTemplates) $sources[] = 'MSHA Form Checklists';

            $htmlMessage  = '<div><p>The checklist item <b>' . $field->title . '</b> is currently in use in: <b>' . implode(', ', $sources) . '</b>.</p>';
            $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> This item cannot be deleted because it is referenced by existing records. It will be automatically marked as <b>Inactive</b> so it is no longer available for new selections.</p></div></div>';

            return response()->json([
                'is_deletable' => false,
                'message'      => $htmlMessage,
            ]);
        }

        return response()->json([
            'is_deletable' => true,
            'message'      => 'Are you sure you want to delete <b>' . $field->title . '</b>? Once removed, it cannot be recovered.',
        ]);
    }
}
