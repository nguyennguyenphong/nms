<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PersonalAccessToken;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\CreatePersonalAccessTokenUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\DeletePersonalAccessTokenUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\GetAllPersonalAccessTokenUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\GetPersonalAccessTokenDetailUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\UpdatePersonalAccessTokenUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PersonalAccessToken\PersonalAccessTokenRequest;
use App\Modules\Admin\Presentation\ViewModels\PersonalAccessToken\PersonalAccessTokenViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Personal Access Tokens.
 */
class PersonalAccessTokenController extends Controller
{
    public function __construct(
        protected readonly CreatePersonalAccessTokenUseCase $createUseCase,
        protected readonly GetAllPersonalAccessTokenUseCase $getAllUseCase,
        protected readonly GetPersonalAccessTokenDetailUseCase $getDetailUseCase,
        protected readonly UpdatePersonalAccessTokenUseCase $updateUseCase,
        protected readonly DeletePersonalAccessTokenUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PersonalAccessTokenViewModel::fromEntity($entity), $entities);

        return view('pages.admin.personal-access-token.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PersonalAccessTokenRequest $request): RedirectResponse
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
        $viewModel = PersonalAccessTokenViewModel::fromEntity($entity);

        return view('pages.admin.personal-access-token.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PersonalAccessTokenRequest $request, int $id): RedirectResponse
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
