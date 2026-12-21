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

class DueDateApproachingReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:due-date-approaching-reminder';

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
        Log::info('DueDateApproachingReminder Command started');
        //Course - Reminders on fixed days
        $courses = Course::with('enrollments')->get();

        $sendnotificationdays = EmailSendNotification::where('email_type', 'due_date_approach_course_email')->pluck('days')->toArray();
        $allData = [];

        foreach ($courses as $course) {
            $today = Carbon::today(); // Get today's date

            $data = $course->enrolled_learners_with_days
                ->filter(function ($item) use ($today) {
                    return Carbon::parse($item['due_date'])->gte($today); // Keep only due dates today or in future
                })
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
            if(!empty($data))
            {   
                // Log::info($data);
                $allData = array_merge($allData, $data);
            }
        }
        // Log::info($allData);
        foreach($allData as $data)
        {
            if (in_array($data['differ_days'], $sendnotificationdays)) {
                $emailData = [
                    'learner_name' => $data['user_name'],
                    'course_name'  => $data['course_title'],
                    'due_date'     => Carbon::parse($data['due_date'])->format('d F Y'),
                ];
                
                $to = $data['user_email'];
                $subject = str_replace('[course_name]', $data['course_title'], getemailnotification(4)->email_subject);
                $htmlContent = View::make('emails.due_date_course_email', ['data' => $emailData])->render();
                if (getemailnotification(4)->email_status == 1) {
                    GeneralCronJob::dispatch($to, $subject, $htmlContent);
                    // $sendGrid->sendEmail($to, $subject, $htmlContent);
                }
            }
        }
       
    }
}
