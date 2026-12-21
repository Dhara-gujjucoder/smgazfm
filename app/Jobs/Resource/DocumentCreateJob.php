<?php

namespace App\Jobs\Resource;

use App\Models\User;
use App\Models\EmailNotification;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class DocumentCreateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    /**
     * Create a new job instance.
     */
    protected $learner_type, $login_user_id, $login_user_name, $document_name;
    public function __construct(array $learner_type = [], int $login_user_id=null, string $login_user_name='', string $document_name='')
    {
        $this->learner_type = $learner_type;
        $this->login_user_id = $login_user_id;
        $this->login_user_name = $login_user_name;
        $this->document_name = $document_name;
    }

    /**
     * Execute the job.
     */
    public function handle(SendGridService $sendGrid): void
    {
        $learnersEmails = User::role('learner')->whereIn('learner_type', $this->learner_type)->active()->pluck('email','name')->toArray();
        $learnersIds = User::select('id as user_id')->role('learner')->whereIn('learner_type', $this->learner_type)->active()->get()->toArray();
        $EmailNotification = EmailNotification::where('id', 20)->first();
        if(!empty($learnersEmails) && count($learnersEmails) > 0){
            foreach($learnersEmails as $user_name => $email){
                $to = $email;
                $subject = $EmailNotification->email_subject;
                $htmlContent = view('emails.create_document_email', ['data' => ['name' => $this->login_user_name, 'url' => '#', 'user_name' => $user_name, 'document_name' => $this->document_name]])->render();
                if (getemailnotification(20)->email_status == 1) {
                    Log::info("Document create email sent to: {$to}");
                    $sendGrid->sendEmail($to, $subject, $htmlContent);
                }
            }
        }
        Log::info(print_r($learnersIds, true));
        //Notification
        sendRoleBasedNotification(
            2,
            14,
            [
                'createdby' => $this->login_user_name,
                'documentName' => $this->document_name
            ],
            'learner.resources.documents.index',
            
            [],
            $learnersIds,
            [],
            $this->login_user_id
        );
    }
}
