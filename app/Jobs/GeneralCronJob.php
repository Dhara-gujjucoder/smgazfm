<?php

namespace App\Jobs;

use App\Services\SendGridService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class GeneralCronJob implements ShouldQueue
{
   use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public $to;
    public $subject;
    public $htmlContent;
    public $attachmentPath;

    public function __construct($to, $subject, $htmlContent, $attachmentPath = null)
    {
        $this->to = $to;
        $this->subject = $subject;
        $this->htmlContent = $htmlContent;
        $this->attachmentPath = $attachmentPath;
    }

    public function handle()
    {
        $sendGrid = new SendGridService();
        $sendGrid->sendEmail(
            $this->to,
            $this->subject,
            $this->htmlContent,
            $this->attachmentPath
        );
    }
}
