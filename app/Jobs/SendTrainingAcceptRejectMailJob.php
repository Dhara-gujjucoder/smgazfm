<?php

namespace App\Jobs;

use App\Models\TrainingScheduleWaitingList;
use App\Services\SendGridService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendTrainingAcceptRejectMailJob implements ShouldQueue
{
    use Queueable, IsMonitored;
    protected $data;
    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        if ($this->data['status'] == '2') {

            $sendGrid = new SendGridService();

            // Self-enroll: waitlist uses template 33; normal self-enroll uses template 36
            if (!empty($this->data['is_self_enrolled'])) {
                if (!empty($this->data['is_waiting_list'])) {
                    if (getemailnotification(33)->email_status == 1) {
                        $toLearner = $this->data['current_user_email'];
                        $subject = getemailnotification(33)->email_subject;
                        foreach ($this->data as $key => $value) {
                            if (is_string($value) || is_numeric($value)) {
                                $subject = str_replace('[' . $key . ']', (string) $value, $subject);
                            }
                        }
                        $htmlContent = view('emails.waitlist_training_email', ['data' => $this->data])->render();
                        $sendGrid->sendEmail($toLearner, $subject, $htmlContent);

                        if (!empty($this->data['waiting_list_id'])) {
                            TrainingScheduleWaitingList::where('id', $this->data['waiting_list_id'])
                                ->update(['remarks' => 'waitlist_email_sent']);
                        }
                    }
                } else {
                    if (getemailnotification(36)->email_status == 1) {
                        $toLearner = $this->data['current_user_email'];
                        $subject = getemailnotification(36)->email_subject;
                        $htmlContent = view('emails.self_enroll_training_email', ['data' => $this->data])->render();
                        $sendGrid->sendEmail($toLearner, $subject, $htmlContent);
                    }

                    $toInstructors = collect($this->data['instructor_emails'] ?? [])
                        ->diff([$this->data['current_user_email']])
                        ->unique()
                        ->values()
                        ->toArray();
                    if (!empty($toInstructors) && getemailnotification(36)->email_status == 1) {
                        $subject = getemailnotification(36)->email_subject;
                        $htmlContent = view('emails.self_enroll_training_email', ['data' => $this->data])->render();
                        $sendGrid->sendEmail($toInstructors, $subject, $htmlContent);
                    }
                }
            } else {
                // Regular invitation accept
                $to = collect($this->data['instructor_emails'])
                    ->diff([$this->data['current_user_email']])
                    ->unique()
                    ->values()
                    ->toArray();
                $subject = getemailnotification(24)->email_subject;
                $htmlContent = view('emails.learner_accept_training_request_email', ['data' => $this->data])->render();
                if (getemailnotification(24)->email_status == 1) {
                    $sendGrid->sendEmail($to, $subject, $htmlContent);
                }

                if (getemailnotification(32)->email_status == 1) {
                    $to = $this->data['current_user_email'];
                    $subject = getemailnotification(32)->email_subject;
                    $htmlContent = view('emails.learner_accept_training_confirm_email', ['data' => $this->data])->render();
                    $sendGrid->sendEmail($to, $subject, $htmlContent);
                }
            }

        } elseif ($this->data['status'] == '3') {

            $to = collect($this->data['instructor_emails'])
                ->diff([$this->data['current_user_email']])
                ->unique()
                ->values()
                ->toArray();
            $subject = getemailnotification(25)->email_subject;
            $htmlContent = view('emails.learner_reject_training_request_email', ['data' => $this->data])->render();
            $sendGrid = new SendGridService();
            if (getemailnotification(25)->email_status == 1) {
                $sendGrid->sendEmail($to, $subject, $htmlContent);
            }
        }
    }
}
