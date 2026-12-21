<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Course;
use App\Services\SendGridService;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendMentionNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    protected $mail_data;

    /**
     * Create a new job instance.
     */
    public function __construct(array $mail_data)
    {
        $this->mail_data = $mail_data;
    }
    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->mail_data as $data) {

            Log::info($data['share_type']);
            $subject = str_replace('[name]', $data['from_name'], getemailnotification(14)->email_subject);
            $subject = str_replace('[share_type]', $data['share_type'], $subject);
            $subject = str_replace('[title]', $data['title'], $subject);


            $htmlContent = View::make('emails.document_comment', ['data' => $data])->render();
            $sendGrid = new SendGridService();
            $sendGrid->sendEmail($data['to'], $subject, $htmlContent);
        }
    }
}
