<?php

namespace App\Admin\Http\Controllers\Website\EventRegistration;

use App\Admin\Application\UseCases\EventRegistration\CreateEventRegistrationUseCase;
use App\Admin\Application\UseCases\EventRegistration\DeleteEventRegistrationUseCase;
use App\Admin\Application\UseCases\EventRegistration\GetAllEventRegistrationUseCase;
use App\Admin\Application\UseCases\EventRegistration\GetEventRegistrationDetailUseCase;
use App\Admin\Application\UseCases\EventRegistration\UpdateEventRegistrationUseCase;
use App\Admin\Http\Requests\EventRegistration\EventRegistrationRequest;
use App\Admin\Presentation\ViewModels\EventRegistration\EventRegistrationViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class EventRegistrationController extends Controller
{
    protected CreateEventRegistrationUseCase $createUseCase;

    protected GetAllEventRegistrationUseCase $getAllUseCase;

    protected GetEventRegistrationDetailUseCase $getDetailUseCase;

    protected UpdateEventRegistrationUseCase $updateUseCase;

    protected DeleteEventRegistrationUseCase $deleteUseCase;

    public function __construct(
        CreateEventRegistrationUseCase $createUseCase,
        GetAllEventRegistrationUseCase $getAllUseCase,
        GetEventRegistrationDetailUseCase $getDetailUseCase,
        UpdateEventRegistrationUseCase $updateUseCase,
        DeleteEventRegistrationUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => EventRegistrationViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = EventRegistrationViewModel::fromEntity($entity);

        return view('pages.admin.event-registration.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(EventRegistrationRequest $request, string $code): RedirectResponse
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
