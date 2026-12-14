<?php

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $otp,
        public array $metaData = []
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mã OTP đặt lại mật khẩu - '.config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-otp',
            with: [
                'user' => $this->user,
                'otp' => $this->otp,
                'expiresIn' => $this->metaData['expires_in'] ?? 5,
                'ip' => $this->metaData['ip'] ?? 'Không rõ',
                'device' => $this->metaData['device'] ?? 'Không rõ',
                'time' => $this->metaData['time'] ?? now()->toDateTimeString(),
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
