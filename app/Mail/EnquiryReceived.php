<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// The email the owner receives when someone submits the contact form.
class EnquiryReceived extends Mailable
{
    public function __construct(public array $enquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            // Pressing Reply answers the visitor when they left an email address.
            replyTo: $this->enquiry['email'] ? [$this->enquiry['email']] : [],
            subject: 'Website: '.$this->enquiry['topic'].' message from '.$this->enquiry['name'],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.enquiry');
    }
}
