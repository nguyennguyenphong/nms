<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Controllers\Website\FAQ;

use App\Models\Faq;
use App\Modules\Admin\Domain\Enums\FaqCategory;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\User\Application\Services\Faq\FaqDisplayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class FAQController extends Controller
{
    public function __construct(
        private readonly FaqDisplayService $faqDisplayService,
    ) {}

    public function index(): Response
    {
        return Inertia::render('user/faq/index', [
            'faqs' => $this->faqDisplayService->getActiveFaqs(),
            'categoryOptions' => FaqCategory::toSelectOptions(),
            'submitUrl' => route('faq.store'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asker_name' => ['required', 'string', 'min:2', 'max:150'],
            'asker_email' => ['required', 'email', 'max:150'],
            'category' => ['nullable', 'string', Rule::enum(FaqCategory::class)],
            'question' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $baseSlug = Str::slug($validated['question']);
        $slug = $baseSlug !== '' ? $baseSlug.'-'.Str::lower(Str::random(5)) : 'faq-'.Str::lower(Str::random(8));

        Faq::query()->create([
            'slug' => Str::limit($slug, 255, ''),
            'category' => $validated['category'] ?? FaqCategory::General->value,
            'question' => trim($validated['question']),
            'answer' => null,
            'asker_name' => isset($validated['asker_name']) ? trim((string) $validated['asker_name']) : null,
            'asker_email' => mb_strtolower(trim($validated['asker_email'])),
            'is_featured' => false,
            'show_on_website' => false,
            'send_email_on_answer' => true,
            'is_active' => true,
            'display_order' => 100,
        ]);

        return back()->with([
            'type' => 'success',
            'message' => 'Đã tiếp nhận câu hỏi. Quý Thầy sẽ giải đáp và gửi phản hồi qua email trong thời gian sớm nhất.',
        ]);
    }
}
