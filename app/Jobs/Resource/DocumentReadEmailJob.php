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

class DocumentReadEmailJob implements ShouldQueue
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
    Log::info('Job 1');
    $to = User::role(['admin', 'super_admin'])->active()->get()->pluck('email')->diff([$this->data['login_user_email']])->toArray();
    Log::info('Job 2');
    $notify_users = User::select('id as user_id')->role(['admin', 'super_admin'])->active()->get()->toArray(); //->diff([$this->data['login_user_id']])->toArray();
    Log::info('Job 3');
    $subject = getemailnotification(21)->email_subject;
    Log::info('Job 4');
    $htmlContent = view('emails.read_document_email', ['data' => $this->data])->render();
    Log::info('Job 5');
    $sendGrid = new SendGridService();
    Log::info('Job 6');

    if (getemailnotification(21)->email_status == 1) {Log::info('Job 7');
      $sendGrid->sendEmail($to, $subject, $htmlContent);
    }

    Log::info($this->data['route']);
    /***** Notification *****/
     sendMultiRoleNotification(
            [1, 2],
            15,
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
