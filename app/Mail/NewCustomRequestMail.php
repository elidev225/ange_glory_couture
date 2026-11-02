<?php

namespace App\Mail;

use App\Models\CustomRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewCustomRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CustomRequest $customRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Nouvelle demande sur mesure de '.$this->customRequest->name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin.new-custom-request');
    }
}
