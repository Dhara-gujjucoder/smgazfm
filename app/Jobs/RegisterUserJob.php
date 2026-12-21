<?php

namespace App\Jobs;

use Carbon\Carbon;
use App\Models\User;
use App\Services\SendGridService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class RegisterUserJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    protected $user;
    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(SendGridService $sendGrid): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60), // link valid for 60 minutes
            [
                'id' => $this->user->id,
                'hash' => sha1($this->user->email),
            ]
        );

        $data = [
            'name'  =>  $this->user->name,
            'phone_number' =>  $this->user->phone,
            'email' =>  $this->user->email,
            'url'   =>  $verificationUrl,
        ];

        /* Email send to register user */
        $to =  $this->user->email;
        $subject = 'Verify Email';
        $htmlContent = View::make('emails.email_verification', ['data' => $data])->render();
        if (getemailnotification(19)->email_status == 1) {
            $sendGrid->sendEmail($to, $subject, $htmlContent);
        }


        /* Email send to admin */
        $to = get_email_cred_settings()->notification_email;
        $subject = 'Request for Course Access Approval';
        $htmlContent = View::make('emails.new_user_notify_to_admin', ['data' => $data])->render();
        if (getemailnotification(18)->email_status == 1) {
            $sendGrid->sendEmail($to, $subject, $htmlContent);
        }
    }
}
