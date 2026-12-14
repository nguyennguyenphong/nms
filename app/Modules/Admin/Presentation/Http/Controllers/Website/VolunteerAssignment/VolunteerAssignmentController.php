<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerAssignment;

use App\Modules\Admin\Application\UseCases\VolunteerAssignment\CreateVolunteerAssignmentUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\DeleteVolunteerAssignmentUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\GetAllVolunteerAssignmentUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\GetVolunteerAssignmentDetailUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\UpdateVolunteerAssignmentUseCase;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignment\VolunteerAssignmentRequest;
use App\Modules\Admin\Presentation\ViewModels\VolunteerAssignment\VolunteerAssignmentViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VolunteerAssignmentController extends Controller
{
    public function __construct(
        protected readonly CreateVolunteerAssignmentUseCase $createUseCase,
        protected readonly GetAllVolunteerAssignmentUseCase $getAllUseCase,
        protected readonly GetVolunteerAssignmentDetailUseCase $getDetailUseCase,
        protected readonly UpdateVolunteerAssignmentUseCase $updateUseCase,
        protected readonly DeleteVolunteerAssignmentUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => VolunteerAssignmentViewModel::fromEntity($entity), $entities);

        return view('pages.admin.volunteer-assignment.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(VolunteerAssignmentRequest $request): RedirectResponse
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
        $viewModel = VolunteerAssignmentViewModel::fromEntity($entity);

        return view('pages.admin.volunteer-assignment.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(VolunteerAssignmentRequest $request, int $id): RedirectResponse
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
