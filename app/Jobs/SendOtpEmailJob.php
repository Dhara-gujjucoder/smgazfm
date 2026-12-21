<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Services\SendGridService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendOtpEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $email;
    public $otp;
    public $source;
    public $queuedAt;

    public function __construct($email, $otp, $source = 'unknown')
    {
        $this->email = $email;
        $this->otp = $otp;
        $this->source = $source;
        $this->queuedAt = now()->toDateTimeString();
    }

    public function handle(SendGridService $sendGrid)
    {
        $releasedAt = now();
        $queueWaitSeconds = $this->queueWaitSeconds($releasedAt);
        $queueName = $this->queue ?: 'default';

        Log::info('OTP email released from queue', [
            'email' => $this->email,
            'queue' => $queueName,
            'source' => $this->source,
            'queued_at' => $this->queuedAt,
            'released_at' => $releasedAt->toDateTimeString(),
            'queue_wait_seconds' => $queueWaitSeconds,
            'attempts' => $this->attempts(),
        ]);

        $to = $this->email;
        $subject = 'Admin Login OTP – Secure Access';
        $htmlContent = View::make('emails.otp_email', ['otp' => $this->otp])->render();

        $result = $sendGrid->sendEmail($to, $subject, $htmlContent);
        $sentAt = now();

        $context = [
            'email' => $this->email,
            'queue' => $queueName,
            'source' => $this->source,
            'queued_at' => $this->queuedAt,
            'released_at' => $releasedAt->toDateTimeString(),
            'sent_at' => $sentAt->toDateTimeString(),
            'queue_wait_seconds' => $queueWaitSeconds,
            'send_duration_seconds' => $releasedAt->diffInSeconds($sentAt),
            'total_seconds_since_queued' => $this->queueWaitSeconds($sentAt),
            'attempts' => $this->attempts(),
        ];

        if (is_string($result)) {
            Log::error('OTP email send failed', $context + ['error' => $result]);
            return;
        }

        Log::info('OTP email sent', $context);
    }

    public function failed(\Throwable $exception)
    {
        Log::error('OTP email job failed', [
            'email' => $this->email,
            'queue' => $this->queue ?: 'default',
            'source' => $this->source,
            'queued_at' => $this->queuedAt,
            'failed_at' => now()->toDateTimeString(),
            'attempts' => $this->attempts(),
            'error' => $exception->getMessage(),
        ]);
    }

    private function queueWaitSeconds(Carbon $until): ?int
    {
        if (empty($this->queuedAt)) {
            return null;
        }

        return Carbon::parse($this->queuedAt)->diffInSeconds($until);
    }
}
