<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


class TestEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(SendGridService $sendGrid): void
    {
        $to =  'dharaj.gc@gmail.com';
        $subject = 'Testing Email from Queue';
        $htmlContent = View::make('mail')->render();
        Log::info("Sending test email from queue, email to: {$to}");
        $sendGrid->sendEmail($to, $subject, $htmlContent);
    }
}
