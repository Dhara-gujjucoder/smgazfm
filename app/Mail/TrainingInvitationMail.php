<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\TrainingSchedule;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use App\Models\TrainingScheduleLearner;
use Illuminate\Mail\Mailables\Envelope;

class TrainingInvitationMail extends Mailable
{
    use Queueable, SerializesModels;
    public $data;
    /**
     * Create a new message instance.
     */
    public function __construct(User $learner, TrainingSchedule $schedule)
    {
        // $this->data = ['learner' => $learner, 'schedule' => $schedule];
        $this->data = [
            'user_name' => $learner->name,
            'schedule_name' => $schedule->title,
            'scheduled_on' => date('M d, Y', strtotime($schedule->scheduled_on)),
            'scheduled_from' => date('h:i A', strtotime($schedule->scheduled_from)),
            'scheduled_to' => date('h:i A', strtotime($schedule->scheduled_to)),
            'expiry_date' => date('M d, Y', strtotime($schedule->expiry_date))
        ];
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: getemailnotification(23)->email_subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.schedule_training_email',
            with: ['data' => $this->data],
        );
    }
    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
