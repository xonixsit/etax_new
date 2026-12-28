<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailOTPVerify extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $otp) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'OTP Verification',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.mail_otp_verify',
            with: ['otp' => $this->otp]
        );
    }
}
