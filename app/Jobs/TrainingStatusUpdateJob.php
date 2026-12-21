<?php

namespace App\Jobs;

use Carbon\Carbon;
use App\Models\User;
use App\Models\TrainingSchedule;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use App\Models\TrainingScheduleLearner;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class TrainingStatusUpdateJob implements ShouldQueue
{
    use Queueable, IsMonitored;

    protected $id;
    protected $status;
    protected $userEmail;

    /**
     * Create a new job instance.
     */
    public function __construct($id, string $status, $userEmail)
    {
        $this->id = $id;
        $this->status = $status;
        $this->userEmail = $userEmail;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $training = TrainingSchedule::with(['template.training_types', 'location.parentLocation', 'creator:id,name'])->find($this->id);
        $schedule_learners = $training->learners()->pluck('user_id')->toArray();
        $training_instructors_ids = $training->instructors()->pluck('instructor_id')->toArray();
        $all_users = array_unique(array_merge($schedule_learners, $training_instructors_ids));
        Log::info('all_users', $all_users);


        //Currently it is common for both
        $data = [
            'meeting_title' => $training->title,
            'date' => Carbon::parse($training->scheduled_on)->format('d F Y'),
            'host_name' => $training->creator->name,

            'class_detail' => $training->template->title  . ' -> ' . $training->template->training_types->title,
            'location_detail' => $training->training_type == 1 ? $training->meeting_url : $training->location?->parentLocation?->title  . ' -> ' .  $training->location?->title ?? '',
            'start_time' => date('h:i A', strtotime($training->scheduled_from)),
            'end_time' => date('h:i A', strtotime($training->scheduled_to)),
            'meeting_detail' => $training->description,
            'route' => 'class_schedule.show:' . $training->id,
            'classes_in_series' => generate_classes_in_series($training->id, $training->id),
        ];

        $instructorEmails = $training->instructors()->pluck('email');


        if ($this->status == 'completed') {
            $to = User::role(['scheduling_admin', 'scheduling_manager'])->where('status', 1)->pluck('email')
                ->merge($instructorEmails)
                ->diff([$this->userEmail])
                ->unique()
                ->values()
                ->toArray();

            $subject = getemailnotification(26)->email_subject;
            $htmlContent = view('emails.complete_meeting_email', ['data' => $data])->render();
            $sendGrid = new SendGridService();
            if (getemailnotification(26)->email_status == 1) {
                $sendGrid->sendEmail($to, $subject, $htmlContent);
            }

            sendMultiRoleNotification(
                [3, 4],
                24,
                [
                    'training_name' => $data['meeting_title'],
                ],
                $data['route'],
                [],
                [],
                $training_instructors_ids,
                $training->creator->id
            );

        } else {

            $to = User::role(['scheduling_admin', 'scheduling_manager'])->where('status', 1)->pluck('email')
                ->merge($instructorEmails)
                ->diff([$this->userEmail])
                ->unique()
                ->values()
                ->toArray();
            $subject = getemailnotification(28)->email_subject;
            $htmlContent = view('emails.cancel_meeting_email', ['data' => $data])->render();
            $sendGrid = new SendGridService();
            if (getemailnotification(28)->email_status == 1) {
                $sendGrid->sendEmail($to, $subject, $htmlContent);
            }
            $trainingLearners = TrainingScheduleLearner::with('learners')->where('schedule_id', $this->id)->whereIn('invitation_status', [1, 2])->get();
            $learner_emails = $trainingLearners->map(function ($trainingLearners) {
                return $trainingLearners->learners->email;
            })->filter()->toArray();
            foreach ($learner_emails as $email) {
                if (getemailnotification(28)->email_status == 1) {
                    $sendGrid->sendEmail($email, $subject, $htmlContent);
                }
            }

            /*-------------------------------------------------
             ***************** Notification ******************
            -------------------------------------------------*/
            // sendMultiRoleNotification(
            //     [3, 4],
            //     23,
            //     [
            //         'training_name' => $data['meeting_title'],
            //     ],
            //     $data['route'],
            //     [],
            //     [],
            //     $all_users,
            //     $training->creator->id
            // );
        }
    }
}
