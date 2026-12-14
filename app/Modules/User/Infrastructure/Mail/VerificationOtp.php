<?php

namespace App\Modules\User\Infrastructure\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerificationOtp extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  array  $metaData  Contextual data captured during request (ip, device, expires_in)
     */
    public function __construct(
        public User $user,
        public string $otp,
        public array $metaData = []
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Xác nhận đăng ký tài khoản – Chùa Long Khánh',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'template.email.otp.otp-code',
            with: [
                'user' => $this->user,
                'otp' => $this->otp,
                'expiresIn' => $this->metaData['expires_in'] ?? 5,
                'ip' => $this->metaData['ip'] ?? 'Unknown',
                'device' => $this->metaData['device'] ?? 'Unknown',
                'time' => $this->metaData['time'] ?? now(),
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
