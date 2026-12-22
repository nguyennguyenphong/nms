<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Models\EmailSubscriber;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateRenderService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class CampaignNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{name: string, slogan?: ?string, address?: ?string}  $templeInfo
     */
    public function __construct(
        public EmailSubscriber $subscriber,
        public string $subjectLine,
        public string $campaignTitle,
        public string $htmlBody,
        public array $templeInfo,
        public ?string $unsubscribeUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
        );
    }

    public function headers(): Headers
    {
        if (! $this->unsubscribeUrl) {
            return new Headers;
        }

        return new Headers(
            text: [
                'List-Unsubscribe' => '<'.$this->unsubscribeUrl.'>',
                'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
            ],
        );
    }

    public function content(): Content
    {
        $recipientName = trim((string) ($this->subscriber->name ?: $this->subscriber->email));
        $html = app(ExportTemplateRenderService::class)->renderHtml(
            ['emails.campaign-notification', 'emails-campaign-notification', 'campaign-notification'],
            [
                'locale' => 'vi',
                'subjectLine' => $this->subjectLine,
                'templeName' => $this->templeInfo['name'],
                'templeSlogan' => $this->templeInfo['slogan'] ?? null,
                'templeAddress' => $this->templeInfo['address'] ?? null,
                'greeting' => 'Kính gửi quý Phật tử & thiện hữu '.$recipientName.',',
                'campaignTitle' => $this->campaignTitle,
                'htmlBody' => $this->htmlBody,
                'unsubscribeUrl' => $this->unsubscribeUrl,
                'unsubscribeLabel' => 'Hủy đăng ký nhận email',
            ],
            'emails.campaign-notification',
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
