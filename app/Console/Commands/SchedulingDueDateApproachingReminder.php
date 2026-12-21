<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Console\Command;
use App\Models\TrainingSchedule;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use App\Models\EmailSendNotification;
use App\Models\TrainingScheduleLearner;

class SchedulingDueDateApproachingReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:scheduling-due-date-approaching-reminder';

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
        $today = Carbon::today();
        $sendnotificationdays = EmailSendNotification::where('email_type', 'before_due_date')->pluck('days')->toArray();
        $training = TrainingSchedule::with(['template.training_types', 'location.parentLocation', 'creator:id,name', 'learner', 'instructors'])->where('scheduled_on','>', $today)->get();
        foreach ($training as $training) {
            $differ_days = $today->diffInDays(Carbon::parse($training->scheduled_on), false);
            if (!in_array($differ_days, $sendnotificationdays)) {
                continue;
            }

            // Log::info("DueDateApproachingReminder - Differ Days: $differ_days for Training ID: {$training->id} Scheduled On: {$training->scheduled_on}");
            $emailConfig = getemailnotification(27);
            if ($emailConfig->email_status != 1) {
                continue;
            }
            $commonData = [
                'meeting_title'   => $training->title ?? 'NULL',
                'host_name'       => $training->creator?->name,
                'class_detail'    => $training->template->title . ' -> ' . $training->template->training_types->title,
                'location_detail' => $training->training_type == 1 ? $training->meeting_url : $training->location?->parentLocation?->title  . ' -> ' .  $training->location?->title,
                'date'            => date('M d, Y', strtotime($training->scheduled_on)),
                'start_time'      => date('h:i A', strtotime($training->scheduled_from)),
                'end_time'        => date('h:i A', strtotime($training->scheduled_to)),
                'meeting_detail'  => $training->description,
                'classes_in_series' => generate_classes_in_series($training->id, $training->id),
            ];

            /* Learners */
            $learnerIds = TrainingScheduleLearner::where('schedule_id', $training->id)
                ->whereNot('invitation_status', 3)
                ->pluck('user_id');
            foreach ($learnerIds as $learnerId) {
                $learner = User::find($learnerId);
                if($learner){

                    $data = array_merge($commonData, ['name' => $learner->name]);
                    // Log::info('DueDateApproachingReminder - Sending email to: ' . $learner->email);
    
                    $sendGrid->sendEmail(
                        [$learner->email],
                        $emailConfig->email_subject,
                        view('emails.before_due_date_email', compact('data'))->render()
                    );
                    // Log::info('SchedulingDueDateApproachingReminder - Email sent to: ' . $learner->email);
    
                    $data = [
                        'training_name' => $training->title,
                        'due_date' => $training->scheduled_on,
                        'route' => 'class_schedule.show:' . $training->id,
                    ];
    
                    $notify_user = [
                        ['user_id' => $learner->id]
                    ];
    
                    sendMultiRoleNotification(
                        [7],
                        22,
                        [
                            'training_name' => $data['training_name'],
                            'due_date' => $data['due_date'],
                        ],
                        $data['route'],
                        [],
                        $notify_user,
                        [],
                        $training->creator->id
                    );
                }
            }
            /* Clerks */
            // $clerks = User::role('scheduling_clerk')->pluck('email')->toArray();
            // // Log::info('DueDateApproachingReminder - Sending email to clerks: ' . implode(', ', $clerks));

            // $data = array_merge($commonData, ['name' => 'All Clerks']);

            // $sendGrid->sendEmail(
            //     $clerks,
            //     $emailConfig->email_subject,
            //     view('emails.before_due_date_email', compact('data'))->render()
            // );

            $instructors = $training->instructors->pluck('email')->toArray();
            $data = array_merge($commonData, ['name' => 'All Instructors']);
            // Log::info('SchedulingDueDateApproachingReminder - Sending email to instructors: ' . implode(', ', $instructors));
            $sendGrid->sendEmail(
                $instructors,
                $emailConfig->email_subject,
                view('emails.before_due_date_email', compact('data'))->render()
            );
            
            $instructors_ids = $training->instructors->pluck('id')->toArray();
            foreach ($instructors_ids as $instructor_id) {
                $data = [
                    'training_name' => $training->title,
                    'due_date' => $training->scheduled_on,
                    'route' => 'class_schedule.show:' . $training->id,
                ];
    
                $notify_user = [
                    ['user_id' => $instructor_id]
                ];
    
                sendMultiRoleNotification(
                    [7],
                    22,
                    [
                        'training_name' => $data['training_name'],
                        'due_date' => $data['due_date'],
                    ],
                    $data['route'],
                    [],
                    $notify_user,
                    [],
                    $training->creator->id
                );
            }
        }
        // Log::info('-------------------');
    }
}
