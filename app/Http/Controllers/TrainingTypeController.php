<?php

namespace App\Http\Controllers;

use App\Models\TrainingType;
use App\Models\ScheduleTemplate;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;


class TrainingTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data['page_title'] = 'Training Type';
        $data['learner'] = auth()->user();
        if ($request->ajax()) {
            $data = TrainingType::orderBy('id', 'desc')->get();
            $filteredCount = $data->count();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('title', function ($row) {
                    return "<div class='brand-div'>
                            <div class='brand-icon'> <img src='" . ($row->icon ? asset('storage/' . $row->icon) : config('custom.no_data_image')) . "' alt=''></div> 
                            <div class='brand-info table-hed-title'>
                                <h6>" . htmlspecialchars($row->title, ENT_QUOTES, 'UTF-8') . "</h6>
                            </div>
                        </div>";
                })
                ->editColumn('description', function ($row) {
                    return $row->description ? Str::limit($row->description, 70) : '';
                })
                ->addColumn('templates_count', function ($row) {
                    $used_templates = ScheduleTemplate::where('training_type_id', $row->id)->count();
                    return $used_templates ? $used_templates : '0';
                })
                ->editColumn('color', function ($row) {
                    if (!$row->color) return '';
                    return '<div class="common-multi-color-bg black-cont-ft template-color" style="background:'
                        . $row->color . '">';
                })
                ->addColumn('action', function ($row) {
                    $edit_btn = '<a href="javascript:void(0)"  data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                    $delete_btn = '<form action="' . route('training_type.destroy', $row->id) . '" method="post" class="delete-form mb-0 ">'
                        . csrf_field() . method_field('DELETE') . '
                        <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deleteRoom" data-id="' . $row->id . '">' . __('Delete') . '
                        </button>
                    </form>';

                    $action_btn = '<div class="action_btn">';
                    $action_btn .= $edit_btn;
                    $action_btn .= $delete_btn;
                    return $action_btn . '</div>';
                })
                ->editColumn('status', function ($row) {
                    return $row->status ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status', 'title', 'color'])
                ->make(true);
        }
        return view('training_type.index', $data);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $rooms = TrainingType::Create([
            'title' => $request->title,
            'description' => $request->description,
            'color' => $request->color,
            'icon' => $request->hasFile('icon') ? storeImage($request->file('icon'), 'template-icon', 'icon_' . time()) : null,
            'status' => $request->status,
        ]);
        return response()->json(['success' => true, 'message' => 'Training Type added successfully']);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TrainingType $trainingType)
    {
        return response()->json($trainingType);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TrainingType $trainingType)
    {
        if ($request->remove_icon == 1) {
            if ($trainingType->icon) {
                unlinkFile(basename($trainingType->icon), 'template-icon');
            }
            $trainingType->icon = null;
        }
        if ($request->hasFile('icon')) {
            $existingImagePath = $trainingType->icon;
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'template-icon');
            }
        }
        $trainingType->update([
            'title' => $request->title,
            'description' => $request->description,
            'color' => $request->color,
            'icon' => $request->hasFile('icon') ? storeImage($request->file('icon'), 'template-icon', 'icon_' . time()) : $trainingType->icon,
            'status' => $request->status,
        ]);
        return response()->json(['success' => true, 'message' => 'Training Type updated successfully']);
    }

    public function isDeletable($id)
    {
        $restrictionDetails = [];
        $template_ids = ScheduleTemplate::where('training_type_id', $id)->pluck('id')->toArray();
        $templates_count = count($template_ids);

        if ($templates_count > 0) {
            $type_title = TrainingType::findorfail($id);
            $restrictionDetails['type_title'] = $type_title->title;
        }
        if (!empty($restrictionDetails)) {
            $isOrAre = ($templates_count == 1) ? 'is' : 'are';
            $templateWord = ($templates_count == 1) ? 'template' : 'templates';

            $htmlMessage  = '<div><p>There ' . $isOrAre . ' <b>' . $templates_count . '</b> ' . $templateWord . ' using the <b>' . $restrictionDetails['type_title'] . '</b> Type.</p>';
            $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> There ' . $isOrAre . ' ' . $templateWord . ' using this Type. As a result, you can no longer delete it — you can only inactivate it.</p></div></div>';

            return response()->json([
                'is_deletable' => false,
                'message' => $htmlMessage
            ]);
        } else {
            $htmlMessage = 'You want to remove this Training Type? Once removed, it cannot be recovered.';
            return response()->json([
                'is_deletable' => true,
                'message' => $htmlMessage
            ]);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TrainingType $trainingType)
    {
        if ($trainingType->icon) {
            $fileName = basename($trainingType->icon);
            unlinkFile($fileName, 'type-icon');
        }

        $trainingType->delete();
        return redirect()->route('training_type.index')->with('success', 'Training Type deleted successfully.');
    }

    public function deactive($id)
    {
        $trainingType = TrainingType::findorfail($id);
        if (!$trainingType) {
            return response()->json(['success' => false, 'msg' => 'Training Type not found'], 404);
        }
        $trainingType->update(['status' => 0]);
        return response()->json(['success' => true, 'msg' => 'Training Type Status Deactivated']);
    }

}
