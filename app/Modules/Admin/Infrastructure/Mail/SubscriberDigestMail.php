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
            return new Headers();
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
        $locale = in_array($this->subscriber->locale, ['vi', 'en', 'zh'], true)
            ? $this->subscriber->locale
            : 'vi';

        $recipientName = trim((string) ($this->subscriber->name ?: $this->subscriber->email));

        $copy = match ($locale) {
            'en' => [
                'greeting' => 'Dear '.$recipientName.',',
                'intro' => 'Here is your scheduled temple digest with the latest updates matching your preferences.',
                'empty' => 'There are no new updates in your selected categories for this period.',
                'readMore' => 'View details',
                'unsubscribeHint' => 'Do not wish to receive these emails?',
                'unsubscribe' => 'Unsubscribe',
            ],
            'zh' => [
                'greeting' => '尊敬的 '.$recipientName.'，您好：',
                'intro' => '以下是根据您的订阅偏好为您整理的寺院最新资讯摘要。',
                'empty' => '本期暂无符合您订阅偏好的新内容。',
                'readMore' => '查看详情',
                'unsubscribeHint' => '不想再接收此类邮件？',
                'unsubscribe' => '取消订阅',
            ],
            default => [
                'greeting' => 'Kính chào '.$recipientName.',',
                'intro' => 'Dưới đây là bản tin tổng hợp các nội dung mới nhất từ bổn tự theo cấu hình đăng ký của quý vị.',
                'empty' => 'Trong kỳ này chưa có nội dung mới thuộc các chuyên mục quý vị đã đăng ký.',
                'readMore' => 'Xem chi tiết',
                'unsubscribeHint' => 'Nếu quý vị không muốn tiếp tục nhận email này,',
                'unsubscribe' => 'nhấn vào đây để hủy đăng ký',
            ],
        };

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
                'greeting' => $copy['greeting'],
                'introText' => $copy['intro'],
                'emptyText' => $copy['empty'],
                'readMoreLabel' => $copy['readMore'],
                'unsubscribeHint' => $copy['unsubscribeHint'],
                'unsubscribeLabel' => $copy['unsubscribe'],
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
