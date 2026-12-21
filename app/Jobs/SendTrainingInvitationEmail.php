<?php

namespace App\Jobs;

use App\Mail\TrainingInvitationMail;
use App\Models\TrainingSchedule;
use App\Models\User;
use App\Services\SendGridService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendTrainingInvitationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    /**
     * Create a new job instance.
     */

    protected $learnerId;
    protected $scheduleId;
    protected $suppressActionButtons;
    public function __construct($learnerId, $scheduleId, $suppressActionButtons = false)
    {
        $this->learnerId = $learnerId;
        $this->scheduleId = $scheduleId;
        $this->suppressActionButtons = $suppressActionButtons;
    }

    public function handle()
    {
        // Load fresh with required relationships
        $learner = User::findOrFail($this->learnerId);

        $schedule = TrainingSchedule::with([
            'template.training_types',
            'location.parentLocation',
            'creator:id,name',
            'learner',
            'parentSchedule',
        ])->findOrFail($this->scheduleId);

        $learner_schedule = $learner->schedule_invited_learner->where('schedule_id', $schedule->id)->first();
        if ($learner_schedule) {
            if ($learner_schedule->is_mandatory_attend == 1 || $this->suppressActionButtons) {
                $action_buttons_or_text = 'You have been scheduled';
            } else {
                $acceptToken = Crypt::encrypt([
                    'recordId'   => $learner_schedule->id,
                    'action'     => 'accept',
                    'user_id'    => $learner->id,
                ]);

                $rejectToken = Crypt::encrypt([
                    'recordId'   => $learner_schedule->id,
                    'action'     => 'reject',
                    'user_id'    => $learner->id,
                ]);

                $acceptUrl = route('confirmation.email', ['token' => $acceptToken]);
                $rejectUrl = route('confirmation.email', ['token' => $rejectToken]);

                $action_buttons_or_text = '
                <a href="' . $acceptUrl . '" style="padding:10px 15px;background:#28a745;color:#fff;text-decoration:none;margin-right:10px;">Accept</a>
                <a href="' . $rejectUrl . '" style="padding:10px 15px;background:#dc3545;color:#fff;text-decoration:none;">Reject</a>
                ';
            }
        } else {
            $action_buttons_or_text = '';
        }


        $data = [
            'user_name' => $learner->name,
            'training_name' => $schedule->title,
            'class_detail' => $schedule->template->title  . ' -> ' . $schedule->template->training_types->title,
            'location_detail' => $schedule->training_type == 1 ? $schedule->meeting_url : $schedule->location?->parentLocation?->title  . ' -> ' .  $schedule->location?->title ?? '',
            'date' => date('M d, Y', strtotime($schedule->scheduled_on)),
            'start_time' => date('h:i A', strtotime($schedule->scheduled_from)),
            'end_time' => date('h:i A', strtotime($schedule->scheduled_to)),
            'host_name' => $schedule->creator->name,
            'meeting_detail' => $schedule->description,
            'action_buttons_or_text' => $action_buttons_or_text,
            'classes_in_series' => generate_classes_in_series($schedule->id, $schedule->id),
        ];

        $includeSeries = $schedule->shouldIncludeSeriesInCalendar();

        if ($includeSeries) {
            $icsContent = TrainingSchedule::buildIcsContent($schedule->seriesSchedules());
        } else {
            $icsContent = TrainingSchedule::buildIcsContent(collect([$schedule]));
        }

        $data['add_to_calendar'] = $schedule->buildAddToCalendarHtml('single');

        if ($includeSeries) {
            $data['add_to_calendar'] .= '
            <div style="margin-top:10px;font-size:13px;line-height:1.5;color:#555;">
                To add every meeting in this series to your calendar, use the attached <strong>.ics</strong> file
                and import it into Google Calendar, Outlook, or Apple Calendar.
            </div>';
        }

        $to = $learner->email;
        $subject = getemailnotification(23)->email_subject;
        $htmlContent = view('emails.schedule_training_email', ['data' => $data])->render();
        $sendGrid = new SendGridService();
        if (getemailnotification(23)->email_status == 1) {
            $sendGrid->sendEmail($to, $subject, $htmlContent, null, $icsContent);
        }

        // Mail::to($learner->email)
        //     ->send(new TrainingInvitationMail($learner, $schedule));
    }
}
