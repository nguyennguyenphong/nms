<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PolicyTerm;

use App\Modules\Admin\Application\UseCases\Page\CreatePageUseCase;
use App\Modules\Admin\Application\UseCases\Page\GetPageDetailUseCase;
use App\Modules\Admin\Application\UseCases\Page\UpdatePageUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\ViewModels\Page\PageViewModel;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PolicyTermController extends Controller
{
    protected GetPageDetailUseCase $getDetailUseCase;

    protected UpdatePageUseCase $updateUseCase;

    protected CreatePageUseCase $createUseCase;

    public function __construct(
        GetPageDetailUseCase $getDetailUseCase,
        UpdatePageUseCase $updateUseCase,
        CreatePageUseCase $createUseCase
    ) {
        $this->getDetailUseCase = $getDetailUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->createUseCase = $createUseCase;
    }

    /**
     * Display the policies and terms management page.
     *
     * @return View
     */
    public function index(string $code = 'account-policy')
    {
        $validCodes = ['account-policy', 'privacy-policy'];
        if (! in_array($code, $validCodes)) {
            abort(404);
        }

        $accountPolicy = $this->getOrCreatePage('account-policy', [
            'title' => 'Chính sách tài khoản',
            'slug' => 'chinh-sach-tai-khoan',
            'content' => 'Nội dung Chính sách tài khoản đang được cập nhật...',
            'meta_title' => 'Chính sách tài khoản',
            'meta_description' => 'Chính sách tài khoản dành cho Phật tử Chùa Long Khánh.',
            'is_active' => 1,
            'is_system' => 1,
            'version' => 'LK 0.0.0',
        ]);

        $privacyPolicy = $this->getOrCreatePage('privacy-policy', [
            'title' => 'Quyền riêng tư',
            'slug' => 'quyen-rieng-tu',
            'content' => 'Nội dung Chính sách bảo mật và quyền riêng tư đang được cập nhật...',
            'meta_title' => 'Quyền riêng tư',
            'meta_description' => 'Chính sách bảo mật và quyền riêng tư Chùa Long Khánh.',
            'is_active' => 1,
            'is_system' => 1,
            'version' => 'LK 0.0.0',
        ]);

        $activePage = $code === 'account-policy' ? $accountPolicy : $privacyPolicy;

        return view('pages.admin.policy-term.index', [
            'accountPolicy' => PageViewModel::fromEntity($accountPolicy),
            'privacyPolicy' => PageViewModel::fromEntity($privacyPolicy),
            'activePage' => PageViewModel::fromEntity($activePage),
            'activeCode' => $code,
        ]);
    }

    /**
     * Update the specified policy/term.
     */
    public function update(Request $request, string $code): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $existing = $this->getDetailUseCase->execute($code);
        $slug = $validated['slug'] ?: Str::slug($validated['title']);

        $hasChanges = $existing->getTitle() !== $validated['title']
            || $existing->getSlug() !== $slug
            || $existing->getContent() !== $validated['content']
            || $existing->getMetaTitle() !== ($validated['meta_title'] ?? null)
            || $existing->getMetaDescription() !== ($validated['meta_description'] ?? null);

        if (! $hasChanges) {
            return redirect()->back()->with('toast', [
                'type' => 'info',
                'message' => 'Không có sự thay đổi dữ liệu.',
            ]);
        }

        $this->updateUseCase->execute($code, $validated);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật chính sách thành công!',
        ]);
    }

    /**
     * Helper to get or create a page.
     */
    private function getOrCreatePage(string $code, array $defaultData)
    {
        try {
            return $this->getDetailUseCase->execute($code);
        } catch (NotFoundException $e) {
            // Manually insert or run through create use case.
            // Note: CreatePageUseCase generates a new UUID for code, but we want to force the specific code.
            // So we can temporarily insert it directly via Eloquent, then get it.
            Page::create(array_merge($defaultData, [
                'code' => $code,
            ]));

            return $this->getDetailUseCase->execute($code);
        }
    }
}
