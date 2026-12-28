<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Controllers\Website\FAQ;

use App\Models\Faq;
use App\Modules\Admin\Domain\Enums\FaqCategory;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\User\Application\Services\Faq\FaqDisplayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

        try {
            $cleanQuestion = trim(strip_tags((string) $validated['question']));
            $cleanAskerName = trim(strip_tags((string) $validated['asker_name']));
            $baseSlug = Str::slug($cleanQuestion);
            $slug = $baseSlug !== ''
                ? Str::limit($baseSlug, 240, '').'-'.Str::lower(Str::random(6))
                : 'faq-'.Str::lower(Str::random(8));

            DB::transaction(static function () use ($validated, $cleanQuestion, $cleanAskerName, $slug): void {
                Faq::query()->create([
                    'slug' => $slug,
                    'category' => $validated['category'] ?? FaqCategory::General->value,
                    'question' => $cleanQuestion,
                    'answer' => null,
                    'asker_name' => $cleanAskerName,
                    'asker_email' => mb_strtolower(trim((string) $validated['asker_email'])),
                    'is_featured' => false,
                    'show_on_website' => false,
                    'send_email_on_answer' => true,
                    'is_active' => true,
                    'display_order' => 100,
                ]);
            });

            return back()->with([
                'type' => 'success',
                'message' => 'Đã tiếp nhận câu hỏi. Quý Thầy sẽ giải đáp và gửi phản hồi qua email trong thời gian sớm nhất.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to store public FAQ question', ['exception' => $e]);

            return back()->withInput()->with([
                'type' => 'error',
                'message' => 'Không thể gửi câu hỏi lúc này, vui lòng thử lại sau.',
            ]);
        }
    }
}
