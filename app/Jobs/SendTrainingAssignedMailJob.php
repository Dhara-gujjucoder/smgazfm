<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Course;
use App\Models\LearningPath;
use Illuminate\Bus\Queueable;
use App\Models\EmailCredSettings;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendTrainingAssignedMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    protected $mail_data;
    /**
     * Create a new job instance.
     */
    public function __construct(array $mail_data)
    {
        $this->mail_data = $mail_data;
    }

    /**
     * Execute the job.
     */
    public function handle(SendGridService $sendGrid)
    {
        foreach ($this->mail_data as $data) {
            $user = User::find($data['user_id']);
            $course = Course::find($data['course_id']);
            if ($user && $course) {
                $to = $user->email;
                $note = EmailCredSettings::first()->resend_note_message ?? '';
                //Where Type is Course
                if ($data['type'] == 'course') {
                    $emailData = [
                        'course_name' => $course->title,
                        'learner_name' => $user->name,
                        'note' => $data['note'] ? $note : '',
                    ];
                    Log::info($emailData);
                    $subject = str_replace('[course_name]', $course->title, getemailnotification(2)->email_subject); //Get Specific email subject from Helper function
                    $htmlContent = View::make('emails.training_course', ['data' => $emailData])->render();
                    if (getemailnotification(2)->email_status == 1) {
                        $sendGrid->sendEmail($to, $subject, $htmlContent);
                    }
                }
                //Where Type is Learning Path
                elseif ($data['type'] == 'learning_path') {
                    $learningPath = LearningPath::find($data['course_id']); //Here course_id is actually learning_path_id
                    $emailData = [
                        'learning_path_name' => $learningPath->title,
                        'learner_name' => $user->name,
                        'note' => $data['note'] ? $note : '',
                    ];
                    Log::info("Learner Data");
                    Log::info($emailData);
                    if (getemailnotification(2)->email_status == 1) {
                        $subject = str_replace('[learning_path_name]', $learningPath->title, getemailnotification(3)->email_subject); //Get Specific email subject from Helper function
                        $htmlContent = View::make('emails.training_learning_path', ['data' => $emailData])->render();
                        $sendGrid->sendEmail($to, $subject, $htmlContent);
                    }
                }
            }
        }
    }
}
