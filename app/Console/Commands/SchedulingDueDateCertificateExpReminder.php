<?php

namespace App\Console\Commands;

use App\Jobs\GeneralCronJob;
use App\Models\EmailSendNotification;
use App\Models\TrainingSchedule;
use App\Services\SendGridService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class SchedulingDueDateCertificateExpReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:scheduling-due-date-certificate-exp-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(SendGridService $sendGrid)
    {
        $today = Carbon::today();
        $sendnotificationdays = EmailSendNotification::where('email_type', 'before_due_date_certificate')->pluck('days')->toArray();
        // Log::info("SchedulingDueDateCertificateExpReminder - Today's Date: $today, Notification Days: " . implode(', ', $sendnotificationdays));
        $trainings = TrainingSchedule::with(['template.training_types', 'location.parentLocation', 'creator:id,name', 'learner', 'instructors', 'certificates'])->where('status', 5)->get();
        
        foreach ($trainings as $training) {
            $certificates= $training->certificates()->get();
            $total_members = 0;
            foreach ($certificates as $certificate) {
                $differ_days = $today->diffInDays(Carbon::parse($certificate->expiry_date), false);
                if (!in_array($differ_days, $sendnotificationdays)) {
                    continue;
                }                
                
                $data = [
                    'learner_name' => $certificate->user->name,
                    'certificate_name' => $certificate->title,
                    'expire_date' => Carbon::parse($certificate->expiry_date)->format('d-m-Y'),
                    'user_email' => $certificate->user->email,
                ];
                
                $to = $data['user_email'];
                $subject = getemailnotification(31)->email_subject;
                $htmlContent = View::make('emails.certificate_expiration_learner_email', ['data' => $data])->render();
                if (getemailnotification(31)->email_status == 1) {
                    $sendGrid->sendEmail($to, $subject, $htmlContent);
                }
                $total_members++;
                // Log::info("SchedulingDueDateCertificateExpReminder - Sent notification to learner: " . $to . " for certificate ID: " . $certificate->id. " expiring on: " . $data['expire_date']. " training ID: " . $training->id);
            }

            $unique_certificates = $certificates->unique('training_id');
            foreach ($unique_certificates as $certificate) {
                $differ_days = $today->diffInDays(Carbon::parse($certificate->expiry_date), false);
                if (!in_array($differ_days, $sendnotificationdays)) {
                    continue;
                }

                if($total_members > 0){
                    $data = [
                        'certificate_name' => $certificate->title,
                        'totalmembers' => $total_members,
                    ];

                    $to = $training->instructors()->pluck('email')->toArray();
                    $subject = getemailnotification(29)->email_subject;
                    $htmlContent = View::make('emails.certificate_expiration_email', ['data' => $data])->render();
                    if (getemailnotification(29)->email_status == 1) {
                        GeneralCronJob::dispatch($to, $subject, $htmlContent);
                        // $sendGrid->sendEmail($to, $subject, $htmlContent);
                    }

                    // Log::info("SchedulingDueDateCertificateExpReminder - Sent notification to instructors: " . implode(', ', $to) . " for training ID: " . $training->id. " with total expiring certificates: " . $total_members);
                }
            }
        }
    }
}
