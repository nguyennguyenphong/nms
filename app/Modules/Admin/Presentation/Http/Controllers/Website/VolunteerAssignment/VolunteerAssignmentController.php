<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerAssignment;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\CreateVolunteerAssignmentUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\DeleteVolunteerAssignmentUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\GetAllVolunteerAssignmentUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\GetVolunteerAssignmentDetailUseCase;
use App\Modules\Admin\Application\UseCases\VolunteerAssignment\UpdateVolunteerAssignmentUseCase;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignment\VolunteerAssignmentRequest;
use App\Modules\Admin\Presentation\ViewModels\VolunteerAssignment\VolunteerAssignmentViewModel;
use Illuminate\Http\RedirectResponse;

class VolunteerAssignmentController extends Controller
{
    protected CreateVolunteerAssignmentUseCase $createUseCase;

    protected GetAllVolunteerAssignmentUseCase $getAllUseCase;

    protected GetVolunteerAssignmentDetailUseCase $getDetailUseCase;

    protected UpdateVolunteerAssignmentUseCase $updateUseCase;

    protected DeleteVolunteerAssignmentUseCase $deleteUseCase;

    public function __construct(
        CreateVolunteerAssignmentUseCase $createUseCase,
        GetAllVolunteerAssignmentUseCase $getAllUseCase,
        GetVolunteerAssignmentDetailUseCase $getDetailUseCase,
        UpdateVolunteerAssignmentUseCase $updateUseCase,
        DeleteVolunteerAssignmentUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => VolunteerAssignmentViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = VolunteerAssignmentViewModel::fromEntity($entity);

        return view('pages.admin.volunteer-assignment.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(VolunteerAssignmentRequest $request, string $code): RedirectResponse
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
