<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MSHAForms;
use Illuminate\Http\Request;
use App\Models\MshaFormSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Jobs\GenerateMshaPdfJob;
use App\Models\MSHACheckboxField;
use Illuminate\Support\Facades\DB;
use App\Models\TaskTrainingCertificate;
use Illuminate\Support\Facades\Storage;
use App\Models\ApprovedTrainingReceivedTask;
use App\Models\CheckedMSHACheckboxField;
use App\Models\MshaFormSelectedTrainingType;
use App\Models\MshaTrainingType;
use App\Models\TaskManagement;
use App\Models\TrainingSchedule;
use App\Models\ScheduleInstructor;
use Illuminate\Console\View\Components\Task;

class MSHAFormsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'MSHA 5000-23 forms';

        return view('msha_form.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'MSHA 5000-23 forms';
        $data['learners'] = User::role('learner')->get();
        $data['completed_subjects'] = MSHACheckboxField::where('status', 1)->get();

        return view('msha_form.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());
        $form = null;
        DB::transaction(function () use ($request, &$form) {

            /* ===============================
            1. SAVE MSHA FORM
            ================================*/
            $training = $request->training ?? [];
            $location = $request->location ?? [];
            $industry = $request->industry ?? [];


            $data = [
                'serial_number' => $request->serial_number,
                'user_id' => $request->learner_id,
                'training_id' => $request->training_id ?? null,
                'user_id' => $request->learner_id,

                // Training Types
                // 'annual_refresher' => in_array('annual_refresher', $training),
                // 'experienced_miner' => in_array('experienced_miner', $training),
                // 'hazard_training' => in_array('hazard_training', $training),
                // 'new_task' => in_array('new_task', $training),
                // 'new_miner' => in_array('new_miner', $training),
                // 'other_training' => in_array('other_training', $training),
                // 'other_training_text' => $request->other_training,

                // // Locations
                // 'surface' => in_array('surface', $location),
                // 'construction' => in_array('construction', $location),
                // 'underground' => in_array('underground', $location),
                // 'shaft_slope' => in_array('shaft_slope', $location),

                // // Industry
                // 'industry_coal' => in_array('industry_coal', $industry),
                // 'industry_metal' => in_array('industry_metal', $industry),
                // 'industry_nonmetal' => in_array('industry_nonmetal', $industry),

                'training_requirements_completed_date' => $request->training_requirements_completed_date,
                'training_not_completed' => $request->training_not_completed ? 1 : 0,

                'mine_detail' => $request->mine_detail,
                'msha_learner_date' => $request->msha_learner_date,
                'created_by' => auth()->id(),
            ];



            if ($request->filled('editing_msha_form_id')) {
                $form = MSHAForms::findOrFail($request->editing_msha_form_id);
                $form->update($data);
            } else {
                if ($request->filled('training_schedule_learner_id')) {
                    $data['training_schedule_learner_id'] = $request->training_schedule_learner_id;
                }
                $form = MSHAForms::create($data);
            }

            CheckedMSHACheckboxField::where('msha_form_id', $form->id)->delete();

            $allowedIds = MSHACheckboxField::active()->pluck('id')->map(fn($id) => (string) $id)->toArray();

            $filterAllowedCheckboxIds = function ($ids) use ($allowedIds) {
                $ids = $ids ?? [];
                if (empty($allowedIds)) {
                    return $ids;
                }

                return array_values(array_intersect(array_map('strval', $ids), $allowedIds));
            };

            $msha_checkbox_fields_1 = $filterAllowedCheckboxIds($request->msha_checkbox_fields_1);
            $msha_checkbox_fields_2 = $filterAllowedCheckboxIds($request->msha_checkbox_fields_2);
            $msha_checkbox_fields_3 = $filterAllowedCheckboxIds($request->msha_checkbox_fields_3);
            $msha_checkbox_fields_4 = $filterAllowedCheckboxIds($request->msha_checkbox_fields_4);

            foreach ($msha_checkbox_fields_1 as $checkbox_id) {
                CheckedMSHACheckboxField::create([
                    'msha_form_id' => $form->id,
                    'checkbox_id' => $checkbox_id,
                    'field' => 1,
                    'other_text' => $request['other_text_1_' . $checkbox_id] ?? null
                ]);
            }

            foreach ($msha_checkbox_fields_2 as $checkbox_id) {
                CheckedMSHACheckboxField::create([
                    'msha_form_id' => $form->id,
                    'checkbox_id' => $checkbox_id,
                    'field' => 2,
                ]);
            }

            foreach ($msha_checkbox_fields_3 as $checkbox_id) {
                CheckedMSHACheckboxField::create([
                    'msha_form_id' => $form->id,
                    'checkbox_id' => $checkbox_id,
                    'field' => 3,
                ]);
            }

            foreach ($msha_checkbox_fields_4 as $checkbox_id) {
                CheckedMSHACheckboxField::create([
                    'msha_form_id' => $form->id,
                    'checkbox_id' => $checkbox_id,
                    'field' => 4,
                    'other_text' => $request['other_text_4_' . $checkbox_id] ?? null
                ]);
            }

            if ($request->hasFile('live_photo')) {
                $form->geo_location = null;
                $form->live_photo = storeImage($request->file('live_photo'), 'msha/live_photo/', 'live_photo_' . time());
                if ($request->latitude && $request->longitude) {
                    $form->geo_location = $request->latitude . ',' . $request->longitude;
                }
            }


            if ($request->trainer_sign) {

                $image = explode(',', $request->trainer_sign)[1];
                $imageName = 'trainer_sign_' . time() . '.png';
                Storage::disk('public')->put('msha/trainer_signatures/' . $imageName, base64_decode($image));
                $form->trainer_sign = 'msha/trainer_signatures/' . $imageName;
            }

            if ($request->msha_learner_sign) {

                $image = explode(',', $request->msha_learner_sign)[1];
                $imageName = 'msha_learner_sign_' . time() . '.png';
                Storage::disk('public')->put('msha/learner_signatures/' . $imageName, base64_decode($image));
                $form->msha_learner_sign = 'msha/learner_signatures/' . $imageName;
            }

            $form->save();

            /* Persist instructors for this MSHA form on schedule_instructors */
            ScheduleInstructor::where('msha_form_id', $form->id)->delete();
            $trainingId = $request->training_id ?? $form->training_id;
            $instructorIds = array_values(array_unique(array_filter(array_map(
                'intval',
                (array) $request->input('instructors', [])
            ))));
            foreach ($instructorIds as $instructorId) {
                ScheduleInstructor::create([
                    'training_id' => $trainingId ?: null,
                    'instructor_id' => $instructorId,
                    'msha_form_id' => $form->id,
                ]);
            }

            /* ===============================
            2. MSHA TRAINING TYPES SELECTION
            ================================*/
            MshaFormSelectedTrainingType::where('msha_form_id', $form->id)->delete();
            foreach (array_filter(array_unique($request->input('msha_training_type_ids', []))) as $typeId) {
                $typeRecord = MshaTrainingType::find($typeId);
                if (!$typeRecord) continue;
                MshaFormSelectedTrainingType::create([
                    'msha_form_id'          => $form->id,
                    'msha_training_type_id' => $typeId,
                    'other_text'            => $typeRecord->is_other
                        ? ($request->input('other_text_msha_type_' . $typeId) ?: null)
                        : null,
                ]);
            }

            /* ===============================
            3. APPROVED TRAINING RECEIVED (NEW TASK)
            ================================*/
            ApprovedTrainingReceivedTask::where('msha_form_id', $form->id)->delete();
            $newTaskTypeId = MshaTrainingType::where('is_new_task', 1)->where('status', 1)->value('id');
            $selectedTypeIds = array_map('strval', $request->input('msha_training_type_ids', []));
            if ($newTaskTypeId && in_array((string) $newTaskTypeId, $selectedTypeIds, true)) {
                foreach ($request->task_title ?? [] as $i => $task) {
                    if ($task && ($request->task_date[$i] ?? null)) {
                        $new_task = ApprovedTrainingReceivedTask::create([
                            'msha_form_id' => $form->id,
                            'date' => $request->task_date[$i] ?? null,
                            'task' => $task,
                        ]);
                        if ($request->task_student_sign[$i] ?? null) {

                            if (str_starts_with($request->task_student_sign[$i], 'data:image')) {
                                $image = explode(',', $request->task_student_sign[$i])[1];
                                $imageName = 'signature_' . rand() . '.png';
                                Storage::disk('public')->put('msha/task_student_sign/' . $imageName, base64_decode($image));
                                $new_task->student_sign = 'msha/task_student_sign/' . $imageName;
                                $new_task->save();
                            } else {
                                $new_task->student_sign = $request->task_student_sign[$i];
                                $new_task->save();
                            }
                        }
                        if ($request->task_instructor_sign[$i] ?? null) {

                            if (str_starts_with($request->task_instructor_sign[$i], 'data:image')) {
                                $image = explode(',', $request->task_instructor_sign[$i])[1];
                                $imageName = 'signature_' . rand() . '.png';
                                Storage::disk('public')->put('msha/task_instructor_sign/' . $imageName, base64_decode($image));
                                $new_task->instructor_sign = 'msha/task_instructor_sign/' . $imageName;
                                $new_task->save();
                            } else {
                                $new_task->instructor_sign = $request->task_instructor_sign[$i];
                                $new_task->save();
                            }
                        }
                    }
                }
            }
        });

        // GenerateMshaPdfJob::dispatch($form->id,auth()->user()->id);
        $selectedTypeIds = array_values(array_filter(array_unique($request->input('msha_training_type_ids', []))));
        $firstMshaTypeId = $selectedTypeIds[0] ?? null;

        $path = $this->generate_pdf(
            $form->id,
            auth()->id(),
            $request->issue_date,
            $request->expiry_date,
            $firstMshaTypeId,
        );

        return response()->json([
            'status' => true,
            'msha_form_id' => $form->id,
            'file_path' => asset('storage/' . $path),
            'file_name' => basename($path),
            'message' => 'MSHA certificate saved successfully',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        if ($request->filled('msha_form_id')) {
            $training = MSHAForms::where('id', $request->msha_form_id)
                ->with('checked_msha_checkbox_fields', 'new_tasks', 'selected_training_types')->first();
        } else {
            $training = MSHAForms::where('training_schedule_learner_id', $request->learner_id)
                ->where('training_id', $request->training_id)->with('checked_msha_checkbox_fields', 'new_tasks', 'selected_training_types')->first();
        }

        if (!$training) {
            return response()->json([
                'status' => false,
                'training' => '',
                'message' => 'No MSHA record found',
            ]);
        } else {
            return response()->json([
                'status' => true,
                'training' => $training,
                'message' => 'MSHA record found',
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MSHAForms $mSHAForms)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MSHAForms $mSHAForms)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $mSHAForms = MSHAForms::where('id', $request->msha_form_id)->first();
        if (!$mSHAForms) {
            return response()->json([
                'status' => false,
                'message' => 'MSHA record not found',
            ]);
        }
        MSHAForms::where('id', $mSHAForms->id)->delete();
        ApprovedTrainingReceivedTask::where('msha_form_id', $mSHAForms->id)->delete();
        CheckedMSHACheckboxField::where('msha_form_id', $mSHAForms->id)->delete();
        ScheduleInstructor::where('msha_form_id', $mSHAForms->id)->delete();
        TaskTrainingCertificate::where('msha_form_id', $mSHAForms->id)->delete();  //
        return response()->json([
            'status' => true,
            'message' => 'MSHA record deleted successfully',
        ]);
    }

    public function pdf_download()
    {
        // Load Blade into PDF (latest content)

        // return view('msha_form.pdf');
        $pdf = Pdf::loadView('MSHA_form.pdf');

        $fileName = 'MSHAForms-' . now()->year . '.pdf';
        $folder = public_path('MSHA_forms_pdf');

        // Create folder if not exists
        if (! is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        // Path where PDF will be stored
        $savePath = $folder . '/' . $fileName;

        // Delete old file if exists (optional but clean)
        if (file_exists($savePath)) {
            unlink($savePath);
        }

        // Save new PDF (replaces old one automatically)
        $pdf->save($savePath);

        // Download latest PDF
        return $pdf->download($fileName);
    }

    // public function pdf_download()
    // {

    //     $pdf = Pdf::loadView('msha_form.pdf');

    //     $name = 'MSHAForms-' . now()->year . '.pdf';
    //     $downloadName = 'MSHA_forms_pdf/' . $name;
    //     return $pdf->download($downloadName);

    //     // $filename = 'MSHA_forms_pdf/' . $name . '-' . now()->year . '.pdf';
    //     // return $pdf->download($filename);
    // }

    public function pdf_show()
    {
        $this->pdf_download();

        return view('MSHA_form.pdf');
    }

    public function generate_pdf($id, $user_id, $issue_date, $expiry_date, $mshaTypeId = null)
    {


        $approved_training_received_tasks = ApprovedTrainingReceivedTask::with('task_detail')->where('msha_form_id', $id)->get();
        // return view('MSHA_form.gen_pdf', compact('msha_data', 'approved_training_received_tasks', 'checked_completed_subjects'));
        $msha_data = MSHAForms::with('training.template')->where('id', $id)->first();
        if (! $msha_data) {
            return; // Safety exit
        }

        $msha_form_setting = MshaFormSetting::first();
        $training_schedule = TrainingSchedule::where('id', $msha_data->training_id)->get()->first();
        $trainingTypeId = $msha_data->training?->template?->training_type_id;
        $msha_checkbox_fields = MSHACheckboxField::forMshaTrainingType(null);
        $live_photo_image = null;
        // Live Photo temporarily disabled in download PDF
        // $live_photo_image = public_path('storage/' . $msha_data->live_photo);
        // if (!empty($msha_data->live_photo) && file_exists($live_photo_image)) {
        //     fixImageRotation($live_photo_image);
        // }
        /* Prefer instructors saved with this MSHA form; fall back to schedule instructors */
        $instructorIds = ScheduleInstructor::where('msha_form_id', $id)->pluck('instructor_id')->filter()->unique()->values();
        $instructors = User::whereIn('id', $instructorIds)
            ->get(['id', 'name', 'user_msha_id'])
            ->map(fn($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'user_msha_id' => $user->user_msha_id,
            ])
            ->values()
            ->all();
        if (empty($instructors) && $training_schedule) {
            $instructors = $training_schedule->instructors
                ->map(fn($user) => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'user_msha_id' => $user->user_msha_id,
                ])
                ->values()
                ->all();
        }

        // return view('MSHA_form.gen_pdf', compact('msha_data',
        //     'live_photo_image',
        //     'approved_training_received_tasks',
        //     'msha_form_setting',
        //     'instructors'));
        $newTaskFieldId = \App\Models\MSHACheckboxField::newTaskFieldId();
        $approved_training_received = CheckedMSHACheckboxField::where('msha_form_id', $id)->where('field', 1)->get();
        $hasNewTask = MshaFormSelectedTrainingType::where('msha_form_id', $id)
            ->whereHas('mshaTrainingType', fn($q) => $q->where('is_new_task', 1))
            ->exists();
        $pdf = Pdf::loadView('MSHA_form.gen_pdf', compact(
            'msha_data',
            'live_photo_image',
            'approved_training_received_tasks',
            'approved_training_received',
            'msha_form_setting',
            'instructors',
            'msha_checkbox_fields',
            'newTaskFieldId',
            'hasNewTask'
        ))
            ->setPaper('A4', 'portrait');

        // File name
        $title = '';



        if ($training_schedule) {

            $first_title = MshaFormSelectedTrainingType::where('msha_form_id', $id)
                ->with('mshaTrainingType')
                ->get()
                ->map(fn($item) => $item->mshaTrainingType->title ?? '')
                ->filter()
                ->first();

            $title = $first_title ?? '';

            // shorten to 25 chars
            if (strlen($title) > 25) {
                $title = substr($title, 0, 25) . '...';
            }

            $title = $title . ' ' . ($expiry_date ? '- exp' . $expiry_date : '- expnever');
            // $title = ($training_schedule?->template?->title ?? 'MSHA5000-23') .' '. $training_schedule?->location?->title.' '. ($expiry_date ? ' -exp' . $expiry_date : '-expnever');
        } else {
            $title = 'MSHA5000-23' . ($expiry_date ? ' - exp' . $expiry_date : ' - expnever');
        }
        $fileName =  $title . '_' . time() . '.pdf';

        // Storage path
        $path = 'msha/certificate/' . $fileName;

        // Save PDF
        Storage::disk('public')->put($path, $pdf->output());

        $mshaTypeId = $mshaTypeId ?: MshaFormSelectedTrainingType::where('msha_form_id', $id)
            ->orderBy('id')
            ->value('msha_training_type_id');

        // store in task training ertificates
        $task_certitifcate = TaskTrainingCertificate::updateOrCreate([
            'user_id' => $msha_data->user_id,
            'msha_form_id' => $msha_data->id,
        ], [
            'training_id' => $msha_data->training_id ?? null,
            'template_id' => $msha_data->training?->template_id ?? null,
            'msha_type_id' => $mshaTypeId,
            'title' =>  $title, // $fileName,
            'type' => $msha_data->training_id ? 4 : 2,
            'status' => '1',
            'issue_date' => $issue_date ?? date('Y-m-d'),
            'expiry_date' => $expiry_date ?? null,
            'created_by' => $user_id,
            'file_path' => $path,
        ]);

        if ($msha_data->user_id && $mshaTypeId) {
            TaskTrainingCertificate::where('user_id', $msha_data->user_id)
                ->where('msha_type_id', $mshaTypeId)
                ->where('id', '!=', $task_certitifcate->id)
                ->update(['status' => '6']);
        }

        // Optional: save path to DB
        $msha_data->update([
            'certificate_id' => $task_certitifcate->id,
        ]);

        return $path; // return file path ONLY

    }







     /**  "this 3 function are for blank MSHA form PDF download purpose add just for testing purpose"
     * Download a blank printable MSHA form PDF (independent of filled/saved forms).
     */
    public function blank_form_pdf_download()
    {
        $msha_form_setting = MshaFormSetting::first();
        $msha_training_types = MshaTrainingType::active()->get();
        $msha_checkbox_fields = MSHACheckboxField::forMshaTrainingType(null);
        $dynamicCheckboxFields = MSHACheckboxField::active()
            ->whereIn('field', [2, 3, 4])
            ->orderBy('field')
            ->orderBy('title')
            ->get();
        $tasks = TaskManagement::where('status', 1)
            ->whereNull('task_category_id')
            ->with(['subLocations' => function ($q) {
                $q->where('is_parent', 0)->orWhereNull('is_parent')->active();
            }])
            ->get();

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadView('training.msha_form_blank_pdf', compact(
                'msha_form_setting',
                'msha_training_types',
                'msha_checkbox_fields',
                'dynamicCheckboxFields',
                'tasks',
            ))
            ->setPaper('A4', 'portrait');

        $fileName = 'MSHA-5000-23-Blank-Form-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Download a blank MSHA form PDF with only the New Task checkbox pre-checked
     * and the New Task Training Details table visible; all other sections are greyed out.
     */
    public function blank_new_task_pdf_download()
    {
        $msha_form_setting    = MshaFormSetting::first();
        $msha_training_types  = MshaTrainingType::active()->get();
        $msha_checkbox_fields = MSHACheckboxField::forMshaTrainingType(null);
        $dynamicCheckboxFields = MSHACheckboxField::active()
            ->whereIn('field', [2, 3, 4])
            ->orderBy('field')
            ->orderBy('title')
            ->get();

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadView('training.msha_form_blank_new_task_pdf', compact(
                'msha_form_setting',
                'msha_training_types',
                'msha_checkbox_fields',
                'dynamicCheckboxFields',
            ))
            ->setPaper('A4', 'portrait');

        $fileName = 'MSHA-5000-23-New-Task-Blank-Form-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Download a blank MSHA form PDF with "Check if not completed" pre-checked
     * and the Check Subjects Completed section visible. New Task unchecked and hidden.
     */
    public function blank_partial_pdf_download()
    {
        $msha_form_setting    = MshaFormSetting::first();
        $msha_training_types  = MshaTrainingType::active()->get();
        $msha_checkbox_fields = MSHACheckboxField::forMshaTrainingType(null);
        $dynamicCheckboxFields = MSHACheckboxField::active()
            ->whereIn('field', [2, 3, 4])
            ->orderBy('field')
            ->orderBy('title')
            ->get();

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadView('training.msha_form_blank_partial_pdf', compact(
                'msha_form_setting',
                'msha_training_types',
                'msha_checkbox_fields',
                'dynamicCheckboxFields',
            ))
            ->setPaper('A4', 'portrait');

        $fileName = 'MSHA-5000-23-Partial-Completion-Blank-Form-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($fileName);
    }
}
