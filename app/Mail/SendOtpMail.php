<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOtpMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $otp;

    // Constructor untuk OTP
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    // Envelope untuk email
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Send OTP Mail',  // Subject email
        );
    }

    // Konten email
    public function content(): Content
    {
        return new Content(
            view: 'user.otp',  // View yang akan digunakan untuk email
            with: ['otp' => $this->otp],
        );
    }

    // Tidak ada attachment untuk email ini
    public function attachments(): array
    {
        return [];
    }
}
