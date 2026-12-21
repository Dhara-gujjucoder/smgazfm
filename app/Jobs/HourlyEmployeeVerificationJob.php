<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\SendGridService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class HourlyEmployeeVerificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function handle(SendGridService $sendGrid): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id' => $this->user->id,
                'hash' => sha1($this->user->email),
                'hourly_access' => 1,
            ]
        );

        $data = [
            'name' => $this->user->name,
            'phone_number' => $this->user->phone,
            'email' => $this->user->email,
            'url' => $verificationUrl,
        ];

        $to = $this->user->email;
        $subject = 'Verify Email';
        $htmlContent = View::make('emails.email_verification', ['data' => $data])->render();

        if (getemailnotification(19)->email_status == 1) {
            $sendGrid->sendEmail($to, $subject, $htmlContent);
        }
    }
}
