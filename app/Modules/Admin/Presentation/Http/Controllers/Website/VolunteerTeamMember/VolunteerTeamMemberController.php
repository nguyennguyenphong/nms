<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeamMember;

use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\CreateVolunteerTeamMemberUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\DeleteVolunteerTeamMemberUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\GetAllVolunteerTeamMemberUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\GetVolunteerTeamMemberDetailUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\UpdateVolunteerTeamMemberUseCase;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeamMember\VolunteerTeamMemberRequest;
use App\Modules\Admin\Presentation\ViewModels\VolunteerTeamMember\VolunteerTeamMemberViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VolunteerTeamMemberController extends Controller
{
    public function __construct(
        protected readonly CreateVolunteerTeamMemberUseCase $createUseCase,
        protected readonly GetAllVolunteerTeamMemberUseCase $getAllUseCase,
        protected readonly GetVolunteerTeamMemberDetailUseCase $getDetailUseCase,
        protected readonly UpdateVolunteerTeamMemberUseCase $updateUseCase,
        protected readonly DeleteVolunteerTeamMemberUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => VolunteerTeamMemberViewModel::fromEntity($entity), $entities);

        return view('pages.admin.volunteer-team-member.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(VolunteerTeamMemberRequest $request): RedirectResponse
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
        $viewModel = VolunteerTeamMemberViewModel::fromEntity($entity);

        return view('pages.admin.volunteer-team-member.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(VolunteerTeamMemberRequest $request, int $id): RedirectResponse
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
