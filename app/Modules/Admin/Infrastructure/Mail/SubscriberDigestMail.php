<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Models\EmailSubscriber;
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

        return new Content(
            view: 'emails.subscriber-digest',
            with: [
                'locale' => $locale,
                'subjectLine' => $this->subjectLine,
                'frequencyLabel' => $this->frequencyLabel,
                'templeName' => $this->templeInfo['name'],
                'templeSlogan' => $this->templeInfo['slogan'] ?? null,
                'templeAddress' => $this->templeInfo['address'] ?? null,
                'templeContact' => $this->templeInfo['contact'] ?? null,
                'greeting' => 'Kính chào '.$recipientName.',',
                'introText' => 'Dưới đây là bản tin tổng hợp các nội dung mới nhất từ bổn tự theo cấu hình đăng ký của quý vị.',
                'emptyText' => 'Trong kỳ này chưa có nội dung mới thuộc các chuyên mục quý vị đã đăng ký.',
                'readMoreLabel' => 'Xem chi tiết',
                'unsubscribeHint' => 'Nếu quý vị không muốn tiếp tục nhận email này,',
                'unsubscribeLabel' => 'nhấn vào đây để hủy đăng ký',
                'unsubscribeUrl' => $this->unsubscribeUrl,
                'sections' => $this->sections,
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
