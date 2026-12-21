<?php

namespace App\Jobs;

use App\Models\TrainingSchedule;
use App\Models\User;
use App\Services\SendGridService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use romanzipp\QueueMonitor\Traits\IsMonitored;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;

class SendWaitlistPromotedEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    protected int $userId;
    protected int $scheduleId;

    public function __construct(int $userId, int $scheduleId)
    {
        $this->userId     = $userId;
        $this->scheduleId = $scheduleId;
    }

    public function handle(SendGridService $sendGrid): void
    {
        $emailConfig = getemailnotification(34);
        if (! $emailConfig || $emailConfig->email_status != 1) {
            return;
        }

        $user     = User::find($this->userId);
        $training = TrainingSchedule::with([
            'template.training_types',
            'location.parentLocation',
            'creator:id,name',
        ])->find($this->scheduleId);

        if (! $user?->email || ! $training) {
            return;
        }

        $locationDetail = $training->calendarLocationDetail();
        $isSeries = $training->belongsToRecurringSeries();

        // Series promotion enrolls every meeting — attach a multi-event calendar when possible.
        $calendarScope = $isSeries ? 'series' : 'single';
        $addToCalendar = $training->buildAddToCalendarHtml($calendarScope);

        if ($isSeries) {
            $icsContent = TrainingSchedule::buildIcsContent($training->enrollableSeriesSchedules());
        } else {
            $fromTime = Carbon::parse($training->scheduled_on . ' ' . $training->scheduled_from);
            $toTime   = Carbon::parse($training->scheduled_on . ' ' . $training->scheduled_to);

            $event = Event::create($training->title)
                ->startsAt($fromTime)
                ->endsAt($toTime)
                ->description($training->calendarDescription());

            if ($locationDetail !== '') {
                $event->address($locationDetail);
            }

            $icsContent = Calendar::create()->event($event)->get();
        }

        $data = [
            'learner_name'          => $user->name,
            'training_name'         => $training->title,
            'class_detail'          => $training->calendarClassDetail(),
            'location_detail'       => $locationDetail,
            'date'                  => date('M d, Y', strtotime($training->scheduled_on)),
            'start_time'            => date('h:i A', strtotime($training->scheduled_from)),
            'end_time'              => date('h:i A', strtotime($training->scheduled_to)),
            'host_name'             => $training->creator?->name ?? '',
            'meeting_detail'        => $training->description ?? '',
            'action_buttons_or_text' => $isSeries
                ? 'You have been added to all schedules of this training series from the waiting list.'
                : 'You have been added to this training schedule from the waiting list.',
            'add_to_calendar'       => $addToCalendar,
            'classes_in_series'     => generate_classes_in_series($training->id, $training->id),
        ];

        $subject = $emailConfig->email_subject;
        foreach ($data as $key => $value) {
            $subject = str_replace("[$key]", $value, $subject);
        }

        $htmlContent = view('emails.waiting_list_invited_email', ['data' => $data])->render();

        $sendGrid->sendEmail($user->email, $subject, $htmlContent, null, $icsContent);

        Log::info('Waiting list promoted email sent to ' . $user->email . ' for schedule ID ' . $this->scheduleId);
    }
}
