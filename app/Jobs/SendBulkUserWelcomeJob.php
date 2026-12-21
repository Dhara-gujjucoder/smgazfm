<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendBulkUserWelcomeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    protected $userCredentials;

    public function __construct(array $userCredentials)
    {
        $this->userCredentials = $userCredentials;
    }

    public function handle(SendGridService $sendGrid)
    {
        foreach ($this->userCredentials as $entry) {
            $data = [
                'name' => $entry['name'],
                'email' => $entry['email'],
                'password' => $entry['password'],
            ];

            $to = $entry['email'];
            $subject = getemailnotification(1)->email_subject;
            $htmlContent = View::make('emails.learner_registration', ['data' => $data])->render();
            if (getemailnotification(1)->email_status == 1) {
                Log::info("Sending welcome from queue, email to: {$to}");
                $sendGrid->sendEmail($to, $subject, $htmlContent);
            }
        }
    }
}
 