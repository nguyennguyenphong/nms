<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\UserSession;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\UserSession\CreateUserSessionUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\DeleteUserSessionUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\GetAllUserSessionUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\GetUserSessionDetailUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\UpdateUserSessionUseCase;
use App\Modules\Admin\Presentation\Http\Requests\UserSession\UserSessionRequest;
use App\Modules\Admin\Presentation\ViewModels\UserSession\UserSessionViewModel;
use Illuminate\Http\RedirectResponse;

class UserSessionController extends Controller
{
    protected CreateUserSessionUseCase $createUseCase;

    protected GetAllUserSessionUseCase $getAllUseCase;

    protected GetUserSessionDetailUseCase $getDetailUseCase;

    protected UpdateUserSessionUseCase $updateUseCase;

    protected DeleteUserSessionUseCase $deleteUseCase;

    public function __construct(
        CreateUserSessionUseCase $createUseCase,
        GetAllUserSessionUseCase $getAllUseCase,
        GetUserSessionDetailUseCase $getDetailUseCase,
        UpdateUserSessionUseCase $updateUseCase,
        DeleteUserSessionUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => UserSessionViewModel::fromEntity($e), $entities);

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

    public function show(string $id)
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
