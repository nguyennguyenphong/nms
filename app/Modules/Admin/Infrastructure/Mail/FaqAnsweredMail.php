<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Mail;

use App\Helpers\DateTimeHelper;
use App\Models\Faq;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateRenderService;
use App\Modules\Admin\Domain\Enums\FaqCategory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FaqAnsweredMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(
        public Faq $faq,
        public string $templeName = 'Tự Viện',
    ) {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[{$this->templeName}] Hồi đáp câu hỏi Phật pháp của đạo hữu",
        );
    }

    public function content(): Content
    {
        $categoryKey = (string) ($this->faq->category ?: FaqCategory::General->value);
        $categoryLabel = FaqCategory::tryFrom($categoryKey)?->label() ?? ucfirst($categoryKey);
        $answeredAt = DateTimeHelper::formatNullableDateTime($this->faq->answered_at ?? now());

        $html = app(ExportTemplateRenderService::class)->renderHtml(
            ['emails.faq-answered', 'emails-faq-answered', 'faq-answered'],
            [
                'faq' => $this->faq,
                'templeName' => $this->templeName,
                'categoryLabel' => $categoryLabel,
                'answeredAt' => $answeredAt,
                'faqUrl' => route('faq.index'),
            ],
            'emails.faq-answered',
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
