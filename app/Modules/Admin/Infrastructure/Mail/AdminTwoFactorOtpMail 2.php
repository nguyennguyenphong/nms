<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminTwoFactorOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $metaData
     */
    public function __construct(
        public User $user,
        public string $otp,
        public array $metaData = []
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mã xác thực hai bước (2FA) - '.config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-2fa-otp',
            with: [
                'user' => $this->user,
                'otp' => $this->otp,
                'expiresIn' => $this->metaData['expires_in'] ?? 5,
                'ip' => $this->metaData['ip'] ?? 'Không rõ',
                'time' => $this->metaData['time'] ?? now()->toDateTimeString(),
            ],
        );
    }

    /**
     * @return array<int, mixed>
     */
    public function attachments(): array
    {
        return [];
    }
}
