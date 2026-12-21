<?php

namespace App\Jobs\Resource;

use App\Models\User;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class DocumentAcknowledgeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;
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
        $to = User::role(['admin', 'super_admin'])->active()->get()->pluck('email')->diff([$this->data['login_user_email']])->toArray();
        $notify_users = User::select('id as user_id')->role(['admin', 'super_admin'])->active()->get()->toArray();
        $subject = getemailnotification(22)->email_subject;
        $htmlContent = view('emails.acknowledge_document_email', ['data' => $this->data])->render();
        $sendGrid = new SendGridService();

        if (getemailnotification(22)->email_status == 1) {
            $sendGrid->sendEmail($to, $subject, $htmlContent);
        }

        /***** Notification *****/
        sendMultiRoleNotification(
            [1, 2],
            16,
            [
                'user_name' => $this->data['login_user_name'],
                'document_name' => $this->data['document_name']
            ],
             $this->data['route'],
            [],
            $notify_users,
            [],
            $this->data['login_user_id']
        );

          
    }
}
