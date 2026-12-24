<?php

namespace App\Services;

use SendGrid;
use SendGrid\Mail\Mail;
use App\Models\EmailLog;
use App\Models\EmailCredSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class SendGridService
{
    protected $sendgrid;

    public function __construct()
    {
        $this->sendgrid = new SendGrid(Config::get('services.sendgrid.api_key'));
    }

    public function sendEmail($to, $subject, $htmlContent, $attachment = null, $icsContent = null)
    {

        $email = new Mail();
        $email->setFrom(Config::get('services.sendgrid.from.address'), Config::get('services.sendgrid.from.name'));
        $email->setSubject($subject);
        // $email->addTo($to);
        $smtpSetting = EmailCredSettings::first();
        if ($smtpSetting && (int) $smtpSetting->email_disable === 1) {
            Log::info('Email sending is disabled. Skipped subject: ' . $subject);
            if ((int) $smtpSetting->smtp === 1) {
                return response()->json([
                    'status' => 'disabled',
                ]);
            }

            return new class {
                public function statusCode()
                {
                    return 202;
                }

                public function body()
                {
                    return 'Email sending is disabled';
                }
            };
        }
        // Handle multiple recipients
        if (is_array($to)) {
            foreach ($to as $recipient) {
                $email->addTo($recipient);
            }
        } else {
            $email->addTo($to);
        }
        $email->addContent("text/html", $htmlContent);

        if ($attachment && file_exists($attachment)) {
            $fileContent = base64_encode(file_get_contents($attachment));
            $fileName = basename($attachment);
            $mimeType = mime_content_type($attachment);

            $email->addAttachment(
                $fileContent,
                $mimeType,
                $fileName,
                "attachment"
            );
        }



        try {
            if ($smtpSetting && $smtpSetting->smtp == 1) {
                // Dynamically override Laravel mail config for SMTP
                config([
                    'mail.mailers.smtp.host' => $smtpSetting->host,
                    'mail.mailers.smtp.port' => $smtpSetting->port,
                    'mail.mailers.smtp.encryption' => $smtpSetting->encryption,
                    'mail.mailers.smtp.username' => $smtpSetting->username,
                    'mail.mailers.smtp.password' => $smtpSetting->smtp_password,
                    'mail.from.address' => $smtpSetting->from_email,
                    'mail.from.name' => $smtpSetting->from_name,
                ]);

                \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($to, $subject, $htmlContent, $attachment, $icsContent) {
                    if (is_array($to)) {
                        $message->to($to);
                    } else {
                        $message->to($to);
                    }

                    $message->subject($subject);
                    $message->html($htmlContent);

                    if ($attachment && file_exists($attachment)) {
                        $message->attach($attachment);
                    }

                    // Calendar invite
                    if ($icsContent) {
                        $message->attachData(
                            $icsContent,
                            'training-invite.ics',
                            [
                                'mime' => 'text/calendar'
                            ]
                        );
                    }
                });

                Log::info('Mail send from SMTP Cred');
                $this->logEmail($to, $subject, $smtpSetting->from_email ?? Config::get('services.sendgrid.from.address'));
                return response()->json([
                    'status' => 'success',
                ]);
            } else {
                $response = $this->sendgrid->send($email);
                Log::info('Mail send from Sendgrid');
                $this->logEmail($to, $subject, Config::get('services.sendgrid.from.address'));
                return $response;
            }
        } catch (\Exception $e) {
            Log::error('SendGrid Error: ' . $e->getMessage());
            return $e->getMessage();
        }
    }

    private function logEmail($to, $subject, $from): void
    {
        try {
            EmailLog::create([
                'to' => is_array($to) ? implode(', ', $to) : (string) $to,
                'from' => (string) $from,
                'subject' => $subject,
            ]);
        } catch (\Throwable $e) {
            Log::error('Email log failed: ' . $e->getMessage());
        }
    }
}
