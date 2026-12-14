<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRule;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\TempleRule\CreateTempleRuleUseCase;
use App\Modules\Admin\Application\UseCases\TempleRule\GetTempleRuleUseCase;
use App\Modules\Admin\Application\UseCases\TempleRule\UpdateTempleRuleUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleRule\TempleRuleRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleRule\TempleRuleViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TempleRuleController extends Controller
{
    public function __construct(
        private readonly CreateTempleRuleUseCase $createTempleRuleUseCase,
        private readonly GetTempleRuleUseCase $getTempleRuleUseCase,
        private readonly UpdateTempleRuleUseCase $updateTempleRuleUseCase,
    ) {}

    public function index(): View
    {
        $entity = $this->getTempleRuleUseCase->execute();

        $templeRule = $entity ? TempleRuleViewModel::fromEntity($entity) : null;

        return view('pages.admin.temple-rule.index', [
            'templeRule' => $templeRule,
        ]);
    }

    public function store(TempleRuleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->createTempleRuleUseCase->execute($data);

        return redirect()
            ->route('admin.rules.index')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Tạo mới thông tin thành công.',
            ]);
    }

    public function update(TempleRuleRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        $result = $this->updateTempleRuleUseCase->execute($id, $data);

        if (! $result->isDirty) {
            return redirect()
                ->route('admin.rules.index')
                ->with('toast', [
                    'type' => 'info',
                    'message' => 'Không có dữ liệu nào thay đổi.',
                ]);
        }

        return redirect()
            ->route('admin.rules.index')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thông tin thành công.',
            ]);
    }
}
