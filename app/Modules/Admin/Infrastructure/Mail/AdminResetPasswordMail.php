<?php

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Models\User;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateRenderService;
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
        $html = app(ExportTemplateRenderService::class)->renderHtml(
            ['emails.admin-otp', 'emails-admin-otp', 'admin-otp'],
            [
                'user' => $this->user,
                'otp' => $this->otp,
                'expiresIn' => $this->metaData['expires_in'] ?? 5,
                'ip' => $this->metaData['ip'] ?? 'Không rõ',
                'device' => $this->metaData['device'] ?? 'Không rõ',
                'time' => $this->metaData['time'] ?? now()->toDateTimeString(),
            ],
            'emails.admin-otp',
        );

        return new Content(htmlString: $html);
    }

    public function attachments(): array
    {
        return [];
    }
}
