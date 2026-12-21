<?php

namespace App\Notifications;

use App\Services\SendGridService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Validation\ValidationException;


class CustomResetPasswordNotification extends Notification
{
    protected $token = '';
    protected $sendGrid;

    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return [];
    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //                 ->line('The introduction to the notification.')
    //                 ->action('Notification Action', url('/'))
    //                 ->line('Thank you for using our application!');
    // }


    public function sendCustomEmail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => Crypt::encryptString($notifiable->getEmailForPasswordReset()),
        ], false));

        $emailData = [
            'name' => $notifiable->name,
            'actionUrl' => $url,
        ];

        $htmlContent = view('emails.custom_reset', ['data' => $emailData])->render();
        // 3) send via your SendGridService

        if (getemailnotification(10)->email_status == 1) {
            app(SendGridService::class)->sendEmail($notifiable->email, 'Reset Your Password', $htmlContent);
        }else {
            //  return back()->withErrors(['email' => 'Password reset email is temporarily disabled.']);

            throw ValidationException::withMessages([
                'email' => 'Note: Email notifications are temporarily disabled.',
            ]);
        }


        // return null;
        // Still return a MailMessage to satisfy the Notification system

    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
