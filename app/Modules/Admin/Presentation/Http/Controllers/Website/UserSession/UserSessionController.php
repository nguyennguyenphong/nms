<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\UserSession;

use App\Modules\Admin\Application\UseCases\UserSession\CreateUserSessionUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\DeleteUserSessionUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\GetAllUserSessionUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\GetUserSessionDetailUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\UpdateUserSessionUseCase;
use App\Modules\Admin\Presentation\Http\Requests\UserSession\UserSessionRequest;
use App\Modules\Admin\Presentation\ViewModels\UserSession\UserSessionViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserSessionController extends Controller
{
    public function __construct(
        protected readonly CreateUserSessionUseCase $createUseCase,
        protected readonly GetAllUserSessionUseCase $getAllUseCase,
        protected readonly GetUserSessionDetailUseCase $getDetailUseCase,
        protected readonly UpdateUserSessionUseCase $updateUseCase,
        protected readonly DeleteUserSessionUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => UserSessionViewModel::fromEntity($entity), $entities);

        return view('pages.admin.user-session.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(UserSessionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(string $id): View
    {
        $entity = $this->getDetailUseCase->execute($id);
        $viewModel = UserSessionViewModel::fromEntity($entity);

        return view('pages.admin.user-session.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(UserSessionRequest $request, string $id): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($id, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->deleteUseCase->execute($id);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Xóa thành công!',
        ]);
    }
}
