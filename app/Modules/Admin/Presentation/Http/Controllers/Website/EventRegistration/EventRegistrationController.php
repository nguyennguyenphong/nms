<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\EventRegistration;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\EventRegistration\CreateEventRegistrationUseCase;
use App\Modules\Admin\Application\UseCases\EventRegistration\DeleteEventRegistrationUseCase;
use App\Modules\Admin\Application\UseCases\EventRegistration\GetAllEventRegistrationUseCase;
use App\Modules\Admin\Application\UseCases\EventRegistration\GetEventRegistrationDetailUseCase;
use App\Modules\Admin\Application\UseCases\EventRegistration\UpdateEventRegistrationUseCase;
use App\Modules\Admin\Presentation\Http\Requests\EventRegistration\EventRegistrationRequest;
use App\Modules\Admin\Presentation\ViewModels\EventRegistration\EventRegistrationViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Event Registrations.
 */
class EventRegistrationController extends Controller
{
    public function __construct(
        protected readonly CreateEventRegistrationUseCase $createUseCase,
        protected readonly GetAllEventRegistrationUseCase $getAllUseCase,
        protected readonly GetEventRegistrationDetailUseCase $getDetailUseCase,
        protected readonly UpdateEventRegistrationUseCase $updateUseCase,
        protected readonly DeleteEventRegistrationUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => EventRegistrationViewModel::fromEntity($entity), $entities);

        return view('pages.admin.event-registration.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(EventRegistrationRequest $request): RedirectResponse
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
        $viewModel = EventRegistrationViewModel::fromEntity($entity);

        return view('pages.admin.event-registration.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(EventRegistrationRequest $request, int $id): RedirectResponse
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
