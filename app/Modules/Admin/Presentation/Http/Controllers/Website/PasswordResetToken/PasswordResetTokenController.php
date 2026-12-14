<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PasswordResetToken;

use App\Modules\Admin\Application\UseCases\PasswordResetToken\CreatePasswordResetTokenUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\DeletePasswordResetTokenUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\GetAllPasswordResetTokenUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\GetPasswordResetTokenDetailUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\UpdatePasswordResetTokenUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PasswordResetToken\PasswordResetTokenRequest;
use App\Modules\Admin\Presentation\ViewModels\PasswordResetToken\PasswordResetTokenViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Password Reset Tokens.
 */
class PasswordResetTokenController extends Controller
{
    public function __construct(
        protected readonly CreatePasswordResetTokenUseCase $createUseCase,
        protected readonly GetAllPasswordResetTokenUseCase $getAllUseCase,
        protected readonly GetPasswordResetTokenDetailUseCase $getDetailUseCase,
        protected readonly UpdatePasswordResetTokenUseCase $updateUseCase,
        protected readonly DeletePasswordResetTokenUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PasswordResetTokenViewModel::fromEntity($entity), $entities);

        return view('pages.admin.password-reset-token.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PasswordResetTokenRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(int $id): View
    {
        $entity = $this->getDetailUseCase->execute($id);
        $viewModel = PasswordResetTokenViewModel::fromEntity($entity);

        return view('pages.admin.password-reset-token.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PasswordResetTokenRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($id, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->deleteUseCase->execute($id);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Xóa thành công!',
        ]);
    }
}
