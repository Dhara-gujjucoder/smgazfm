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

class DueDateApproachingLearningPathReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:due-date-approaching-learning-path-reminder';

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
        Log::info('DueDateApproachingLearningPathReminder Command started');
        $today = Carbon::today();
        $learningPaths = LearningPath::with(['courses'])->get();
        $sendnotificationdays = EmailSendNotification::where('email_type', 'due_date_learning_path_email')->pluck('days')->toArray();
        // Log::info($sendnotificationdays);

        foreach ($learningPaths as $path) {
            $dueData = $path->due_date_approaching;
            foreach ($dueData as $data) {
                if (!Carbon::parse($data['due_date'])->gte($today)) {
                    continue;
                }
                // Log::info($data);
                if (in_array($data['differ_days'], $sendnotificationdays)) {
                    // Log::info($data['differ_days']);
                    // Log::info($data['user_email']);
                    $emailData = [
                        'learner_name' => $data['user_name'],
                        'course_name'  => $data['course_title'],
                        'due_date'     => Carbon::parse($data['due_date'])->format('d F Y'),
                        'learning_path_name' => $data['learning_path_title']
                    ];

                    $to = $data['user_email'];
                    $subject = str_replace('[learning_path_name]', $data['learning_path_title'], getemailnotification(5)->email_subject);
                    $htmlContent = View::make('emails.due_date_learning_path_email', ['data' => $emailData])->render();
                    if (getemailnotification(5)->email_status == 1) {
                        // $sendGrid->sendEmail($to, $subject, $htmlContent);
                        GeneralCronJob::dispatch($to, $subject, $htmlContent);
                    }
                    // Log::info($to);
                    // Log::info("User {$data['user_email']} has {$data['differ_days']} days left for course: {$data['course_title']} (Due: {$data['due_date']}) in learning path: {$data['learning_path_title']}");
                }
            }
        }
    }
}
