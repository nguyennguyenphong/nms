<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PersonalAccessToken;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\CreatePersonalAccessTokenUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\DeletePersonalAccessTokenUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\GetAllPersonalAccessTokenUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\GetPersonalAccessTokenDetailUseCase;
use App\Modules\Admin\Application\UseCases\PersonalAccessToken\UpdatePersonalAccessTokenUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PersonalAccessToken\PersonalAccessTokenRequest;
use App\Modules\Admin\Presentation\ViewModels\PersonalAccessToken\PersonalAccessTokenViewModel;
use Illuminate\Http\RedirectResponse;

class PersonalAccessTokenController extends Controller
{
    protected CreatePersonalAccessTokenUseCase $createUseCase;

    protected GetAllPersonalAccessTokenUseCase $getAllUseCase;

    protected GetPersonalAccessTokenDetailUseCase $getDetailUseCase;

    protected UpdatePersonalAccessTokenUseCase $updateUseCase;

    protected DeletePersonalAccessTokenUseCase $deleteUseCase;

    public function __construct(
        CreatePersonalAccessTokenUseCase $createUseCase,
        GetAllPersonalAccessTokenUseCase $getAllUseCase,
        GetPersonalAccessTokenDetailUseCase $getDetailUseCase,
        UpdatePersonalAccessTokenUseCase $updateUseCase,
        DeletePersonalAccessTokenUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => PersonalAccessTokenViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
