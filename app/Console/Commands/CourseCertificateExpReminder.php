<?php

namespace App\Console\Commands;

use App\Jobs\GeneralCronJob;
use App\Models\EmailSendNotification;
use App\Models\LearnerCertificate;
use App\Models\TrainingSchedule;
use App\Services\SendGridService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class CourseCertificateExpReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:course-certificate-exp-reminder';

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

        $certificates = LearnerCertificate::whereNotNull('expiry_date')->get();
        foreach ($certificates as $certificate) {
            $differ_days = $today->diffInDays(Carbon::parse($certificate->expiry_date), false);
            if (!in_array($differ_days, $sendnotificationdays)) {
                continue;
            }

            $data = [
                'learner_name' => $certificate->user->name,
                'certificate_name' => $certificate->course->title,
                'expire_date' => Carbon::parse($certificate->expiry_date)->format('d-m-Y'),
                'user_email' => $certificate->user->email,
            ];

            $to = $data['user_email'];
            $subject = getemailnotification(31)->email_subject;
            $htmlContent = View::make('emails.certificate_expiration_learner_email', ['data' => $data])->render();
            if (getemailnotification(31)->email_status == 1) {
                GeneralCronJob::dispatch($to, $subject, $htmlContent);
                // $sendGrid->sendEmail($to, $subject, $htmlContent);
            }                                           
        }
        Log::info("CourseDueDateCertificateExpReminder - Sent notification to all learners");
    }
}
