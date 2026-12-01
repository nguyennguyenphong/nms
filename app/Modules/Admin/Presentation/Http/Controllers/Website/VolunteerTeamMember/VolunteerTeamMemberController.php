<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeamMember;

use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\CreateVolunteerTeamMemberUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\DeleteVolunteerTeamMemberUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\GetAllVolunteerTeamMemberUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\GetVolunteerTeamMemberDetailUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerTeamMember\UpdateVolunteerTeamMemberUseCase;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeamMember\VolunteerTeamMemberRequest;
use App\Modules\Admin\Presentation\ViewModels\VolunteerTeamMember\VolunteerTeamMemberViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class VolunteerTeamMemberController extends Controller
{
    protected CreateVolunteerTeamMemberUseCase $createUseCase;

    protected GetAllVolunteerTeamMemberUseCase $getAllUseCase;

    protected GetVolunteerTeamMemberDetailUseCase $getDetailUseCase;

    protected UpdateVolunteerTeamMemberUseCase $updateUseCase;

    protected DeleteVolunteerTeamMemberUseCase $deleteUseCase;

    public function __construct(
        CreateVolunteerTeamMemberUseCase $createUseCase,
        GetAllVolunteerTeamMemberUseCase $getAllUseCase,
        GetVolunteerTeamMemberDetailUseCase $getDetailUseCase,
        UpdateVolunteerTeamMemberUseCase $updateUseCase,
        DeleteVolunteerTeamMemberUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => VolunteerTeamMemberViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
