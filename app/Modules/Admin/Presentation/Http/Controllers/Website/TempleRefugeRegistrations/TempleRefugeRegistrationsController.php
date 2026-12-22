<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRefugeRegistrations;

use App\Models\TempleRefugePeriod;
use App\Modules\Admin\Application\Services\TempleRefugeRegistration\TempleRefugePeriodService;
use App\Modules\Admin\Application\Services\TempleRefugeRegistration\TempleRefugeRegistrationManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugePeriodRequest;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugeRegistrationRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleRefugeRegistrationsController extends Controller
{
    use HandlesResourceCrud;

    public function __construct(
        private readonly TempleRefugeRegistrationManagementService $service,
        private readonly TempleRefugePeriodService $periodService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, TempleRefugeRegistrationManagementService::SORT_MAP);
        $activePeriod = $this->periodService->getCurrentPeriodForAdmin();

        return Inertia::render('admin/temple-refuge-registrations/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'activePeriod' => $activePeriod,
            'publicRegisterUrl' => route('refuge-registration.index'),
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'create' => route('admin.temple-refuge-registrations.create'),
                'savePeriod' => route('admin.temple-refuge-registrations.periods.store'),
                'periodIndex' => route('admin.temple-refuge-periods.index'),
                'periodCreate' => route('admin.temple-refuge-periods.create'),
                'periodShow' => $activePeriod !== null
                    ? route('admin.temple-refuge-periods.show', ['id' => $activePeriod['id']])
                    : null,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-refuge-registrations/create', [
            ...$this->service->getFormOptions(),
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'store' => route('admin.temple-refuge-registrations.store'),
            ],
        ]);
    }

    public function store(TempleRefugeRegistrationRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->createRegistration($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.temple-refuge-registrations.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create refuge registration', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-refuge-registrations/show', [
            'item' => $this->service->formatRecord($record),
            ...$this->service->getFormOptions(),
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'update' => route('admin.temple-refuge-registrations.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-refuge-registrations.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-refuge-registrations/delete', [
            'item' => $this->service->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'show' => route('admin.temple-refuge-registrations.show', ['id' => $id]),
                'delete' => route('admin.temple-refuge-registrations.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleRefugeRegistrationRequest $request, int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
            } else {
                $changed = $this->service->updateRegistration($record, $request->validated(), Auth::guard('admin')->id());
                $type = $changed ? 'success' : 'info';
                $message = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');
                $response = $this->redirectShowWithFlash('admin.temple-refuge-registrations.show', $id, $type, $message);
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to update refuge registration', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
            } else {
                $this->service->deleteRegistration($record, Auth::guard('admin')->id());
                $response = $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'success', trans('admin.messages.deleted'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to delete refuge registration', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function savePeriod(TempleRefugePeriodRequest $request, ?int $periodId = null): RedirectResponse
    {
        try {
            $this->periodService->savePeriod($request->validated(), Auth::guard('admin')->id(), $periodId);

            return $this->redirectIndexWithFlash(
                'admin.temple-refuge-registrations.index',
                'success',
                trans('admin.templeRefugeRegistrations.periodSaved')
            );
        } catch (\Throwable $e) {
            Log::error('Failed to save refuge registration period', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function togglePeriod(Request $request, int $periodId): RedirectResponse
    {
        $period = TempleRefugePeriod::query()->whereKey($periodId)->first();
        if ($period === null) {
            return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
        }

        $isOpen = $request->boolean('is_open', ! $period->is_open);
        $this->periodService->toggleOpen($period, $isOpen, Auth::guard('admin')->id());

        return $this->redirectIndexWithFlash(
            'admin.temple-refuge-registrations.index',
            'success',
            $isOpen
                ? trans('admin.templeRefugeRegistrations.periodOpened')
                : trans('admin.templeRefugeRegistrations.periodClosed')
        );
    }
}
