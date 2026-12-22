<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Models\User;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateRenderService;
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
        $html = app(ExportTemplateRenderService::class)->renderHtml(
            ['emails.user-password-reset-by-admin', 'emails-user-password-reset-by-admin', 'user-password-reset-by-admin'],
            [
                'user' => $this->user,
                'plainPassword' => $this->plainPassword,
                'templeName' => $this->templeName,
                'resetAt' => $this->resetAt,
            ],
            'emails.user-password-reset-by-admin',
        );

        return new Content(htmlString: $html);
    }

    /**
     * @return array<int, mixed>
     */
    public function attachments(): array
    {
        return [];
    }
}
