<?php

namespace App\Jobs;

use App\Models\MSHAForms;
use App\Models\MSHACheckboxField;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\ApprovedTrainingReceivedTask;
use App\Models\CheckedMSHACheckboxField;
use App\Models\MshaFormSelectedTrainingType;
use App\Models\TaskTrainingCertificate;

class GenerateMshaPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $mshaFormId,$created_by;

    /**
     * Create a new job instance.
     */
    public function __construct(int $mshaFormId,int $created_by)
    {
        $this->mshaFormId = $mshaFormId;
        $this->created_by = $created_by;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $msha_data = MSHAForms::with('training.template')->where('id', $this->mshaFormId)->first();
        if (!$msha_data) {
            return; // Safety exit
        }
        $approved_training_received_tasks = ApprovedTrainingReceivedTask::where('msha_form_id', $msha_data->id)->get();
        $trainingTypeId = $msha_data->training?->template?->training_type_id;
        $msha_checkbox_fields = MSHACheckboxField::forMshaTrainingType(null);
        $newTaskFieldId = MSHACheckboxField::newTaskFieldId();
        $approved_training_received = CheckedMSHACheckboxField::where('msha_form_id', $msha_data->id)->where('field', 1)->get();
        $hasNewTask = MshaFormSelectedTrainingType::where('msha_form_id', $msha_data->id)
            ->whereHas('mshaTrainingType', fn($q) => $q->where('is_new_task', 1))
            ->exists();
        // return view('msha_form.gen_pdf', compact('msha_data', 'approved_training_received_tasks', 'checked_completed_subjects'));
        $pdf = Pdf::loadView('msha_form.gen_pdf', compact(
            'msha_data',
            'approved_training_received_tasks',
            'approved_training_received',
            'msha_checkbox_fields',
            'newTaskFieldId',
            'hasNewTask'
        ))
            ->setPaper('A4', 'portrait');

        // File name
        $fileName = 'msha-certificate-' . $msha_data->serial_number . '.pdf';

        // Storage path
        $path = 'msha/certificate/' . $fileName;

        // Save PDF
        Storage::disk('public')->put($path, $pdf->output());

        //store in task training ertificates
        $task_certitifcate = TaskTrainingCertificate::createOrUpdate([
            'user_id' => $msha_data->user_id,
            'training_id' => $msha_data->training_id
        ],[
            'template_id' => $msha_data->training->template_id,
            'title' => 'MSHA 5000-23 ' . $msha_data->training->title . '_certificate',
            'type' => 2,
            'status' => '1',
            'issue_date' => $request->cert_issue_date ?? date('Y-m-d'),
            'expiry_date' => $request->cert_expiry_date ?? date('Y-m-d'),
            'created_by' => $this->created_by,
            'msha_form_id' => $msha_data->id,
            'file_path' => $path
        ]);

        // Optional: save path to DB
        $msha_data->update([
            'certificate_id' => $task_certitifcate->id
        ]);
    }
}
