<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRefugePeriods;

use App\Modules\Admin\Application\Services\TempleRefugeRegistration\TempleRefugePeriodService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugePeriodRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleRefugePeriodsController extends Controller
{
    use HandlesResourceCrud;

    public function __construct(
        private readonly TempleRefugePeriodService $periodService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, TempleRefugePeriodService::SORT_MAP);

        return Inertia::render('admin/temple-refuge-periods/index', [
            'items' => $this->periodService->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->periodService->getStats(),
            'publicRegisterUrl' => route('refuge-registration.index'),
            'urls' => [
                'index' => route('admin.temple-refuge-periods.index'),
                'create' => route('admin.temple-refuge-periods.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-refuge-periods/create', [
            'urls' => [
                'index' => route('admin.temple-refuge-periods.index'),
                'store' => route('admin.temple-refuge-periods.store'),
            ],
        ]);
    }

    public function store(TempleRefugePeriodRequest $request): RedirectResponse
    {
        try {
            $model = $this->periodService->savePeriod($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.temple-refuge-periods.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple refuge period', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->periodService->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-refuge-periods.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-refuge-periods/show', [
            'item' => $this->periodService->formatPeriod($record),
            'urls' => [
                'index' => route('admin.temple-refuge-periods.index'),
                'update' => route('admin.temple-refuge-periods.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-refuge-periods.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->periodService->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-refuge-periods.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-refuge-periods/delete', [
            'item' => $this->periodService->formatPeriod($record),
            'urls' => [
                'index' => route('admin.temple-refuge-periods.index'),
                'show' => route('admin.temple-refuge-periods.show', ['id' => $id]),
                'delete' => route('admin.temple-refuge-periods.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleRefugePeriodRequest $request, int $id): RedirectResponse
    {
        try {
            $record = $this->periodService->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-refuge-periods.index', 'error', trans('admin.messages.notFound'));
            } else {
                $this->periodService->savePeriod($request->validated(), Auth::guard('admin')->id(), $id);
                $response = $this->redirectShowWithFlash('admin.temple-refuge-periods.show', $id, 'success', trans('admin.messages.updated'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to update temple refuge period', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->periodService->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-refuge-periods.index', 'error', trans('admin.messages.notFound'));
            } elseif (! $this->periodService->deletePeriod($record, Auth::guard('admin')->id())) {
                $response = $this->redirectBackWithError(trans('admin.templeRefugePeriods.cannotDeleteWithRegistrations'));
            } else {
                $response = $this->redirectIndexWithFlash('admin.temple-refuge-periods.index', 'success', trans('admin.messages.deleted'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple refuge period', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
