<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserPasswordResetByAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(
        public User $user,
        public string $plainPassword,
        public string $templeName,
        public string $resetAt,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[{$this->templeName}] Cấp lại mật khẩu tài khoản",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user-password-reset-by-admin',
            with: [
                'user' => $this->user,
                'plainPassword' => $this->plainPassword,
                'templeName' => $this->templeName,
                'resetAt' => $this->resetAt,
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
