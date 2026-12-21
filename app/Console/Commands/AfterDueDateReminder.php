<?php

namespace App\Console\Commands;

use App\Jobs\GeneralCronJob;
use App\Models\Course;
use App\Models\EmailSendNotification;
use App\Services\SendGridService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class AfterDueDateReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:after-due-date-reminder';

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
        Log::info('AfterDueDateReminder Command started');
        //Course - Reminders on fixed days
        $sendnotificationdays = EmailSendNotification::where('email_type', 'after_due_date_course_email')->where('send_email_type', 'onetime')->pluck('days')->toArray();
        if (!empty($sendnotificationdays)) {
            $courses = Course::with('enrollments')->get();
            $allData = [];

            foreach ($courses as $course) {
                $data = $course->overdue_learners_with_days
                    ->map(function ($item) {
                        return [
                            'differ_days'  => $item['differ_days'],
                            'course_title' => $item['course_title'],
                            'due_date'     => $item['due_date'],
                            'user_name'    => $item['user_name'],
                            'user_email'   => $item['user_email'],
                        ];
                    })
                    ->values()
                    ->toArray();
                if (!empty($data)) {
                    $allData = array_merge($allData, $data);
                    // Log::info($allData);
                }
            }
            foreach ($allData as $data) {
                if (in_array($data['differ_days'], $sendnotificationdays)) {
                    $emailData = [
                        'learner_name' => $data['user_name'],
                        'course_name'  => $data['course_title'],
                        'due_date'     => Carbon::parse($data['due_date'])->format('d F Y'),
                    ];

                    $to = $data['user_email'];
                    $subject = str_replace('[course_name]', $data['course_title'], getemailnotification(6)->email_subject);
                    $htmlContent = View::make('emails.after_due_date_course_email', ['data' => $emailData])->render();
                    if (getemailnotification(6)->email_status == 1) {
                        GeneralCronJob::dispatch($to, $subject, $htmlContent);
                        // $sendGrid->sendEmail($to, $subject, $htmlContent);
                    }
                    // Log::info($to);
                }
            }
        }

        //Course - Recurring Reminders
        else {
            $sendnotificationdays = EmailSendNotification::where('email_type', 'after_due_date_course_email')->where('send_email_type', 'recurring')->value('days');
            if (!is_null($sendnotificationdays)) {
                $courses = Course::with('enrollments')->get();
                $allData = [];

                foreach ($courses as $course) {
                    $data = $course->overdue_learners_with_days
                        ->map(function ($item) {
                            return [
                                'differ_days'  => $item['differ_days'],
                                'course_title' => $item['course_title'],
                                'due_date'     => $item['due_date'],
                                'user_name'    => $item['user_name'],
                                'user_email'   => $item['user_email'],
                            ];
                        })
                        ->values()
                        ->toArray();
                    if (!empty($data)) {
                        $allData = array_merge($allData, $data);
                        Log::info($allData);
                    }
                }
                foreach ($allData as $data) {
                    $differ_days = $data['differ_days'];

                    if ($differ_days > 0 && $differ_days % $sendnotificationdays === 0) {
                        // Log::info($data['user_email']);
                        $emailData = [
                            'learner_name' => $data['user_name'],
                            'course_name'  => $data['course_title'],
                            'due_date'     => Carbon::parse($data['due_date'])->format('d F Y'),
                        ];

                        $to = $data['user_email'];
                        $subject = str_replace('[course_name]', $data['course_title'], getemailnotification(6)->email_subject);
                        $htmlContent = View::make('emails.after_due_date_course_email', ['data' => $emailData])->render();
                        if (getemailnotification(6)->email_status == 1) {
                            $sendGrid->sendEmail($to, $subject, $htmlContent);
                        }
                    }
                }
            }
        }
    }
}
