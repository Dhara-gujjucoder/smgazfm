<?php

namespace App\Jobs;

use App\Services\SendGridService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\View;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendContactSupportEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public string $recipient;
    public array $payload;

    public function __construct(string $recipient, array $payload)
    {
        $this->recipient = $recipient;
        $this->payload = $payload;
    }

    public function handle()
    {
        $emailConfig = getemailnotification(35);
        if (!$emailConfig || $emailConfig->email_status != 1) {
            return;
        }

        $data = array_merge($this->payload, [
            'date' => now()->format('d F Y'),
        ]);

        $subject = $emailConfig->email_subject ?? 'Contact Support Request from [name]';
        foreach ($data as $key => $value) {
            $subject = str_replace('[' . $key . ']', $value, $subject);
        }

        $htmlContent = View::make('emails.contact_support', [
            'data' => $data,
        ])->render();

        $sendGrid = new SendGridService();
        $sendGrid->sendEmail($this->recipient, $subject, $htmlContent);
    }
}
