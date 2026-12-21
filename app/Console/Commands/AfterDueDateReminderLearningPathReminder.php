<?php

namespace App\Console\Commands;

use App\Jobs\GeneralCronJob;
use App\Models\EmailSendNotification;
use App\Models\LearningPath;
use App\Services\SendGridService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class AfterDueDateReminderLearningPathReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:after-due-date-reminder-learning-path-reminder';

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
        Log::info('AfterDueDateReminderLearningPathReminder Command started');
        $sendnotificationdays = EmailSendNotification::where('email_type', 'after_due_date_learning_path_email')->where('send_email_type', 'onetime')->pluck('days')->toArray();
        //Learning Path - Reminders on fixed days
        if (!empty($sendnotificationdays)) {
            $learningPaths = LearningPath::with(['courses'])->get();
            foreach ($learningPaths as $path) {
                $overdue = $path->overdue_reminder;
                foreach ($overdue as $data) {
                    // Log::info($data);
                    if (in_array($data['differ_days'], $sendnotificationdays)) {
                        $emailData = [
                            'learner_name' => $data['user_name'],
                            'course_name'  => $data['course_title'],
                            'due_date'     => Carbon::parse($data['due_date'])->format('d F Y'),
                            'learning_path_name' => $data['learning_path_title']
                        ];


                        // Log::info($data);
                        $to = $data['user_email'];
                        $subject = str_replace('[learning_path_name]', $data['learning_path_title'], getemailnotification(7)->email_subject);
                        $htmlContent = View::make('emails.after_due_date_learning_path_email', ['data' => $emailData])->render();
                        if (getemailnotification(7)->email_status == 1) {
                            GeneralCronJob::dispatch($to, $subject, $htmlContent);
                            // $sendGrid->sendEmail($to, $subject, $htmlContent);
                        }
                    }
                }
            }
        }

        //Learning Path - Recurring Reminders
        else {
            $sendnotificationdays = EmailSendNotification::where('email_type', 'after_due_date_learning_path_email')->where('send_email_type', 'recurring')->value('days');
            if (!is_null($sendnotificationdays)) {
                $learningPaths = LearningPath::with(['courses'])->get();
                foreach ($learningPaths as $path) {
                    $overdue = $path->overdue_reminder;
                    foreach ($overdue as $data) {
                        $differ_days = $data['differ_days'];

                        if ($differ_days > 0 && $differ_days % $sendnotificationdays === 0) {
                            $emailData = [
                                'learner_name' => $data['user_name'],
                                'course_name'  => $data['course_title'],
                                'due_date'     => Carbon::parse($data['due_date'])->format('d F Y'),
                                'learning_path_name' => $data['learning_path_title']
                            ];

                            $to = $data['user_email'];
                            // Log::info($to);
                            $subject = str_replace('[learning_path_name]', $data['learning_path_title'], getemailnotification(7)->email_subject);
                            $htmlContent = View::make('emails.after_due_date_learning_path_email', ['data' => $emailData])->render();
                            if (getemailnotification(7)->email_status == 1) {
                                $sendGrid->sendEmail($to, $subject, $htmlContent);
                            }
                        }
                    }
                }
            }
        }
    }
}
