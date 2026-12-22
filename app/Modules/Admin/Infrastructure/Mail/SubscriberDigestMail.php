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

class SubscriberDigestMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<int, array{type: string, title: string, items: array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>}>  $sections
     * @param  array{name: string, slogan?: ?string, address?: ?string, contact?: ?string}  $templeInfo
     */
    public function __construct(
        public EmailSubscriber $subscriber,
        public array $sections,
        public array $templeInfo,
        public string $subjectLine,
        public string $frequencyLabel,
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
        $locale = 'vi';
        $recipientName = trim((string) ($this->subscriber->name ?: $this->subscriber->email));

        $html = app(ExportTemplateRenderService::class)->renderHtml(
            ['emails.subscriber-digest', 'emails-subscriber-digest', 'subscriber-digest'],
            [
                'locale' => $locale,
                'subjectLine' => $this->subjectLine,
                'frequencyLabel' => $this->frequencyLabel,
                'templeName' => $this->templeInfo['name'],
                'templeSlogan' => $this->templeInfo['slogan'] ?? null,
                'templeAddress' => $this->templeInfo['address'] ?? null,
                'templeContact' => $this->templeInfo['contact'] ?? null,
                'greeting' => 'Kính gửi quý Phật tử & thiện hữu '.$recipientName.',',
                'introText' => 'Kính gửi đến quý vị bản tin tổng hợp các Phật sự, pháp âm và tin tức mới nhất từ bổn tự theo chuyên mục quý vị đã đăng ký.',
                'emptyText' => 'Trong kỳ này bổn tự chưa có thông tin mới thuộc các chuyên mục quý vị đã đăng ký.',
                'readMoreLabel' => 'Xem chi tiết',
                'unsubscribeHint' => 'Nếu quý vị không muốn tiếp tục nhận email Phật sự này,',
                'unsubscribeLabel' => 'nhấn vào đây để hủy đăng ký',
                'unsubscribeUrl' => $this->unsubscribeUrl,
                'sections' => $this->sections,
            ],
            'emails.subscriber-digest',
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
