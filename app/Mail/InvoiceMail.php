<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $invoice,
        public $user,
        public $invoice_link
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'An Invoice from ' . config('app.name') . '!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.invoice',
            with: [
                'invoice' => $this->invoice,
                'user' => $this->user,
                'invoice_link' => $this->invoice_link,
            ]
        );
    }
}
