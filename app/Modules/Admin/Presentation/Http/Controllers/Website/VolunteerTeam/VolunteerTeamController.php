<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeam;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\CreateVolunteerTeamUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\DeleteVolunteerTeamUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\GetAllVolunteerTeamUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\GetVolunteerTeamDetailUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\UpdateVolunteerTeamUseCase;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeam\VolunteerTeamRequest;
use App\Modules\Admin\Presentation\ViewModels\VolunteerTeam\VolunteerTeamViewModel;
use Illuminate\Http\RedirectResponse;

class VolunteerTeamController extends Controller
{
    protected CreateVolunteerTeamUseCase $createUseCase;

    protected GetAllVolunteerTeamUseCase $getAllUseCase;

    protected GetVolunteerTeamDetailUseCase $getDetailUseCase;

    protected UpdateVolunteerTeamUseCase $updateUseCase;

    protected DeleteVolunteerTeamUseCase $deleteUseCase;

    public function __construct(
        CreateVolunteerTeamUseCase $createUseCase,
        GetAllVolunteerTeamUseCase $getAllUseCase,
        GetVolunteerTeamDetailUseCase $getDetailUseCase,
        UpdateVolunteerTeamUseCase $updateUseCase,
        DeleteVolunteerTeamUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => VolunteerTeamViewModel::fromEntity($e), $entities);

        return view('pages.admin.volunteer-team.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(VolunteerTeamRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = VolunteerTeamViewModel::fromEntity($entity);

        return view('pages.admin.volunteer-team.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(VolunteerTeamRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($code, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }

    public function destroy(string $code): RedirectResponse
    {
        $this->deleteUseCase->execute($code);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Xóa thành công!',
        ]);
    }
}
