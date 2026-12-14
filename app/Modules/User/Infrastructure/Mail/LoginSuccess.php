<?php

namespace App\Modules\User\Infrastructure\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginSuccess extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  User  $user  The authenticated user
     * @param  array  $metaData  Request context (ip, device, login_at) passed from HTTP layer
     */
    public function __construct(
        public User $user,
        public array $metaData = []
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Đăng nhập thành công - Chùa Long Khánh',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'template.email.success.login-success',
            with: [
                'user' => $this->user,
                'loginAt' => $this->metaData['login_at'] ?? now(),
                'ip' => $this->metaData['ip'] ?? 'Unknown',
                'device' => $this->metaData['device'] ?? 'Unknown',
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
