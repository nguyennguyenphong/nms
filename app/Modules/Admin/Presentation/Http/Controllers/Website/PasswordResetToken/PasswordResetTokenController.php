<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PasswordResetToken;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\CreatePasswordResetTokenUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\DeletePasswordResetTokenUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\GetAllPasswordResetTokenUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\GetPasswordResetTokenDetailUseCase;
use App\Modules\Admin\Application\UseCases\PasswordResetToken\UpdatePasswordResetTokenUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PasswordResetToken\PasswordResetTokenRequest;
use App\Modules\Admin\Presentation\ViewModels\PasswordResetToken\PasswordResetTokenViewModel;
use Illuminate\Http\RedirectResponse;

class PasswordResetTokenController extends Controller
{
    protected CreatePasswordResetTokenUseCase $createUseCase;

    protected GetAllPasswordResetTokenUseCase $getAllUseCase;

    protected GetPasswordResetTokenDetailUseCase $getDetailUseCase;

    protected UpdatePasswordResetTokenUseCase $updateUseCase;

    protected DeletePasswordResetTokenUseCase $deleteUseCase;

    public function __construct(
        CreatePasswordResetTokenUseCase $createUseCase,
        GetAllPasswordResetTokenUseCase $getAllUseCase,
        GetPasswordResetTokenDetailUseCase $getDetailUseCase,
        UpdatePasswordResetTokenUseCase $updateUseCase,
        DeletePasswordResetTokenUseCase $deleteUseCase
    ) {
        $this->createUseCase = $createUseCase;
        $this->getAllUseCase = $getAllUseCase;
        $this->getDetailUseCase = $getDetailUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->deleteUseCase = $deleteUseCase;
    }

    public function index()
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($e) => PasswordResetTokenViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
