<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeam;

use App\Modules\Admin\Application\UseCases\VolunteerTeam\CreateVolunteerTeamUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\DeleteVolunteerTeamUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\GetAllVolunteerTeamUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\GetVolunteerTeamDetailUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeam\UpdateVolunteerTeamUseCase;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeam\VolunteerTeamRequest;
use App\Modules\Admin\Presentation\ViewModels\VolunteerTeam\VolunteerTeamViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VolunteerTeamController extends Controller
{
    public function __construct(
        protected readonly CreateVolunteerTeamUseCase $createUseCase,
        protected readonly GetAllVolunteerTeamUseCase $getAllUseCase,
        protected readonly GetVolunteerTeamDetailUseCase $getDetailUseCase,
        protected readonly UpdateVolunteerTeamUseCase $updateUseCase,
        protected readonly DeleteVolunteerTeamUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => VolunteerTeamViewModel::fromEntity($entity), $entities);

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

    public function show(int $id): View
    {
        $entity = $this->getDetailUseCase->execute($id);
        $viewModel = VolunteerTeamViewModel::fromEntity($entity);

        return view('pages.admin.volunteer-team.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(VolunteerTeamRequest $request, int $id): RedirectResponse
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
