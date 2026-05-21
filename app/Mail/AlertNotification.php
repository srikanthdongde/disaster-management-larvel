<?php

namespace App\Mail;

use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AlertNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Alert $alert;

    public function __construct(Alert $alert)
    {
        $this->alert = $alert;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🚨 Emergency Alert: ' . $this->alert->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.alert',
            with: ['alert' => $this->alert],
        );
    }
}
