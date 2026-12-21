<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\MshaTrainingType;
use App\Models\ScheduleCertificateSettings;
use App\Models\ScheduleTemplate;
use App\Models\TrainingSchedule;
use App\Models\TrainingTemplate;
use App\Models\TrainingType;
use Yajra\DataTables\DataTables;

class ScheduleTemplateController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->training_type_id);
        $data['page_title'] = 'Class Templates';
        $data['learner'] = auth()->user();
        $data['training_types'] = TrainingType::where('status', 1)->get();
        $data['scheduleCertificates'] = ScheduleCertificateSettings::where('type', 1)->orderBy('certificate_name')->get();
        $data['mshaTrainingTypes'] = MshaTrainingType::where('status', 1)->orderBy('title')->get();
        if ($request->ajax()) {
            $data = ScheduleTemplate::orderBy('id', 'desc')
                ->when($request->filled('training_type_id'), function ($q) use ($request) {
                    if ($request->training_type_id != null && $request->training_type_id != 'all') {
                        $q->where('training_type_id', $request->training_type_id);
                    }
                })
                ->get();
            $filteredCount = $data->count();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('creator.name', function ($row) {
                    return $row->creator->name ?? 'Unknown'; // Display total courses count
                })
                ->addColumn('training_type_id', function ($row) {
                    return $row->training_types->title ?? '-'; // Display total courses count
                })
                ->editColumn('title', function ($row) {
                    return "<div class='brand-div'>
                            <div class='brand-icon'> <img src='" . ($row->training_types && $row->training_types->icon ? asset('storage/' . $row->training_types->icon) : config('custom.no_data_image')) . "' alt=''></div>
                            <div class='brand-info table-hed-title'>
                                <h6>" . htmlspecialchars($row->title, ENT_QUOTES, 'UTF-8') . "</h6>
                            </div>
                        </div>";
                })
                ->editColumn('description', function ($row) {
                    return $row->description ? Str::limit($row->description, 25) : ''; // Display description
                })
                ->editColumn('asarco_certificate', function ($row) {
                    return $row->asarco_certificate ? 'Yes' : 'No';
                })
                ->editColumn('is_certificate', function ($row) {
                    return $row->is_certificate ? 'Yes'  :  'No';
                })
                ->editColumn('msha_certificate', function ($row) {
                    return $row->msha_certificate ? 'Yes' :  'No';
                })
                ->editColumn('color', function ($row) {
                    if (!$row->training_types) return '';
                    return '<div class="common-multi-color-bg black-cont-ft  template-color" style="background:'
                        . $row->training_types->color . '">';
                    //<div style="width:50px; height:50px; border-radius:4px; border:1px solid #ccc; background:' . $row->color . ';"></div>
                })
                ->addColumn('action', function ($row) {
                    $edit_btn = '<a href="javascript:void(0)"  data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                    $delete_btn = '<form action="' . route('class_template.destroy', $row->id) . '" method="post" class="delete-form">'
                        . csrf_field() . method_field('DELETE') . '
                        <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deleteRoom" data-id="' . $row->id . '">' . __('Delete') . '
                        </button>
                    </form>';

                    $action_btn = '<div class="action_btn">';

                    $Url = url($row->slug);

                    $copy_btn = '<button type="button" class="btn btn-outline-warning template-copy-btn btn-sm copy-btn table-sm-btn"
                                data-url="' . $Url . '">' . __('Copy URL') . '</button>';

                    $action_btn .= $edit_btn;
                    $action_btn .= $delete_btn;
                    $action_btn .= $copy_btn;

                    return $action_btn . '</div>';
                })
                ->editColumn('status', function ($row) {
                    return $row->status ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status', 'title', 'color'])
                ->make(true);
        }
        return view('schedule_template.index', $data);
    }

    public function store(Request $request)
    {
        $isCertificate = $request->boolean('is_certificate') ? 1 : 0;
        $asarcoCertificate = $request->boolean('asarco_certificate') ? 1 : 0;
        $mshaCertificate = $request->boolean('msha_certificate') ? 1 : 0;

        if (!$isCertificate && !$asarcoCertificate && !$mshaCertificate) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => ['certificate_options' => ['Please select at least one certificate option.']],
            ], 422);
        }

        if ($asarcoCertificate && !$request->filled('schedule_certificate_id')) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => ['schedule_certificate_id' => ['Please select a certificate.']],
            ], 422);
        }

        if ($mshaCertificate && !$request->filled('msha_training_type_id')) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => ['msha_training_type_id' => ['Please select at least one MSHA training type.']],
            ], 422);
        }

        $mshaTrainingTypeId = ($mshaCertificate && $request->filled('msha_training_type_id'))
            ? implode(',', (array) $request->msha_training_type_id)
            : null;

        $template = ScheduleTemplate::Create([
            'title' => $request->title,
            'slug' => $request->slug,
            'description' => $request->description,
            'training_type_id' => $request->training_type_id,
            'color' => $request->color,
            'icon' => $request->hasFile('icon') ? storeImage($request->file('icon'), 'template-icon', 'icon_' . time()) : null,
            'status' => $request->status,
            'expire_month' => $request->expire_month,
            'is_certificate' => $isCertificate,
            'msha_certificate' => $mshaCertificate,
            'msha_training_type_id' => $mshaTrainingTypeId,
            'asarco_certificate' => $asarcoCertificate,
            'schedule_certificate_id' => $asarcoCertificate ? $request->schedule_certificate_id : null,
            'created_by' => auth()->user()->id,
        ]);
        $template->load('scheduleCertificate');

        return response()->json([
            'success' => true,
            'message' => 'Schedule Template added successfully',
            'template' => $template,
            'asarco_signatories' => $template->asarcoSignatoryDefaults(),
        ]);
    }

    public function edit($id)
    {
        $scheduletemplate = ScheduleTemplate::findOrFail($id);
        return response()->json($scheduletemplate);
    }

    public function update(Request $request, $id)
    {
        $room = ScheduleTemplate::findOrFail($id);

        if ($request->remove_icon == 1) {
            if ($room->icon) {
                unlinkFile(basename($room->icon), 'template-icon');
            }
            $room->icon = null;
        }

        if ($request->hasFile('icon')) {
            $existingImagePath = $room->icon;
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'template-icon');
            }
        }
        $isCertificate = $request->boolean('is_certificate') ? 1 : 0;
        $asarcoCertificate = $request->boolean('asarco_certificate') ? 1 : 0;
        $mshaCertificate = $request->boolean('msha_certificate') ? 1 : 0;

        if (!$isCertificate && !$asarcoCertificate && !$mshaCertificate) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => ['certificate_options' => ['Please select at least one certificate option.']],
            ], 422);
        }

        if ($asarcoCertificate && !$request->filled('schedule_certificate_id')) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => ['schedule_certificate_id' => ['Please select a certificate.']],
            ], 422);
        }

        if ($mshaCertificate && !$request->filled('msha_training_type_id')) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => ['msha_training_type_id' => ['Please select at least one MSHA training type.']],
            ], 422);
        }

        $mshaTrainingTypeId = ($mshaCertificate && $request->filled('msha_training_type_id'))
            ? implode(',', (array) $request->msha_training_type_id)
            : null;

        $room->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'description' => $request->description,
            'training_type_id' => $request->training_type_id,
            'color' => $request->color,
            'expire_month' => $request->expire_month,
            'is_certificate' => $isCertificate,
            'msha_certificate' => $mshaCertificate,
            'msha_training_type_id' => $mshaTrainingTypeId,
            'asarco_certificate' => $asarcoCertificate,
            'schedule_certificate_id' => $asarcoCertificate ? $request->schedule_certificate_id : null,
            'icon' => $request->hasFile('icon') ? storeImage($request->file('icon'), 'template-icon', 'icon_' . time()) : $room->icon,
            'status' => $request->status,
        ]);

        $room->load('scheduleCertificate');

        return response()->json([
            'success' => true,
            'message' => 'Schedule Template updated successfully',
            'template' => $room,
            'asarco_signatories' => $room->asarcoSignatoryDefaults(),
        ]);
    }

    public function isDeletable($id)
    {
        $restrictionDetails = [];
        $training_schedule_ids = TrainingSchedule::where('template_id', $id)->pluck('id')->toArray();
        $training_count = count($training_schedule_ids);

        if ($training_count > 0) {
            $template = ScheduleTemplate::findorfail($id);
            $restrictionDetails['template_title'] = $template->title;
        }

        if (!empty($restrictionDetails)) {
            $isOrAre = ($training_count == 1) ? 'is' : 'are';
            $trainingWord = ($training_count == 1) ? 'training' : 'trainings';

            $htmlMessage  = '<div><p>There ' . $isOrAre . ' <b>' . $training_count . '</b> ' . $trainingWord . ' using the <b>' . $restrictionDetails['template_title'] . '</b> template.</p>';
            $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> There ' . $isOrAre . ' ' . $trainingWord . ' using this template. As a result, you can no longer delete it — you can only inactivate it.</p></div></div>';

            return response()->json([
                'is_deletable' => false,
                'message' => $htmlMessage
            ]);
        } else {
            $htmlMessage = 'You want to remove this Schedule Templete? Once removed, it cannot be recovered.';
            return response()->json([
                'is_deletable' => true,
                'message' => $htmlMessage
            ]);
        }
    }

    public function deactive($id)
    {
        $template = ScheduleTemplate::findorfail($id);
        if (!$template) {
            return response()->json(['success' => false, 'msg' => 'Template not found'], 404);
        }
        $template->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'Schedule Template Status Deactivated']);
    }

    public function destroy($id)
    {
        $room = ScheduleTemplate::findOrFail($id);
        // dd($room->icon);
        if ($room->icon) {
            $fileName = basename($room->icon);
            unlinkFile($fileName, 'template-icon');
        }

        $room->delete();
        return redirect()->route('class_template.index')->with('success', 'Schedule Template deleted successfully.');
    }


    public function checkSlug(Request $request)
    {
        $exists = ScheduleTemplate::where('slug', $request->slug)
            ->when($request->id, function ($query, $id) {
                return $query->where('id', '!=', $id);
            })
            ->exists();

        // "true" if valid (unique), "false" if invalid
        return response()->json(!$exists);
    }

}
