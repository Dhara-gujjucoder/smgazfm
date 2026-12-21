<?php

namespace App\Jobs;

use App\Models\TrainingScheduleWaitingList;
use App\Services\SendGridService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendWaitlistTrainingEmailJob implements ShouldQueue
{
    use Queueable, IsMonitored;

    public function handle(SendGridService $sendGrid): void
    {
        $emailConfig = getemailnotification(33);
        if ($emailConfig->email_status != 1) {
            return;
        }

        $waitingListEntries = TrainingScheduleWaitingList::with([
            'schedule.template.training_types',
            'schedule.location.parentLocation',
            'schedule.creator:id,name',
            'user:id,name,email',
        ])->where('status', 1)
            ->where(function ($query) {
                $query->whereNull('remarks')
                    ->orWhere('remarks', '!=', 'waitlist_email_sent');
            })
            ->get();

        foreach ($waitingListEntries as $entry) {
            $user = $entry->user;
            $training = $entry->schedule;

            if (!$user?->email || !$training) {
                continue;
            }

            $data = [
                'learner_name' => $user->name,
                'training_name' => $training->title ?? '',
                'class_detail' => ($training->template?->title ?? '') . ' -> ' . ($training->template?->training_types?->title ?? ''),
                'location_detail' => $training->training_type == 1
                    ? ($training->meeting_url ?? '')
                    : ($training->location?->parentLocation?->title . ' -> ' . $training->location?->title),
                'date' => $training->scheduled_on ? date('M d, Y', strtotime($training->scheduled_on)) : '',
                'start_time' => $training->scheduled_from ? date('h:i A', strtotime($training->scheduled_from)) : '',
                'end_time' => $training->scheduled_to ? date('h:i A', strtotime($training->scheduled_to)) : '',
                'host_name' => $training->creator?->name ?? '',
                'meeting_detail' => $training->description ?? '',
            ];

            $subject = $emailConfig->email_subject;
            foreach ($data as $key => $value) {
                $subject = str_replace("[$key]", $value, $subject);
            }

            $htmlContent = view('emails.waitlist_training_email', ['data' => $data])->render();

            $sendGrid->sendEmail([$user->email], $subject, $htmlContent);

            Log::info('Waitlist training email sent to ' . $user->email . ' for schedule ID ' . $entry->schedule_id);

            $entry->update(['remarks' => 'waitlist_email_sent']);
        }
    }
}
