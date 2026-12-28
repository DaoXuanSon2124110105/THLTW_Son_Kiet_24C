<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PasswordOtpMail extends Mailable
{
    public function __construct(
        public readonly string $otp,
        public readonly int $minutes,
        public readonly string $name,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Mã OTP đổi mật khẩu');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.password-otp');
    }
}
