<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHeroes;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroMediaHelper;
use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleHeroes\TempleHeroRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleHeroesController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'title' => 'title',
        'heroMode' => 'hero_mode',
        'hero_mode' => 'hero_mode',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'sourceType' => 'source_type',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly TempleHeroService $service,
        private readonly TempleHeroMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);

        $items = $this->service->paginateAndFormat(
            $filters,
            fn ($query, $search, $columns) => $this->applyLikeSearch($query, $search, $columns),
        );

        $isInertiaRequest = $request->header('X-Inertia') === 'true';
        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json([
                'data' => $items->items(),
                'total' => $items->total(),
                'current_page' => $items->currentPage(),
                'per_page' => $items->perPage(),
                'stats' => $this->service->stats(),
            ]);
        }

        return Inertia::render('admin/temple-heroes/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => Inertia::defer(fn (): array => $this->service->stats()),
            'urls' => [
                'index' => route('admin.temple-heroes.index'),
                'create' => route('admin.temple-heroes.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-heroes/create', [
            ...$this->service->formOptions(),
            'urls' => [
                'index' => route('admin.temple-heroes.index'),
                'store' => route('admin.temple-heroes.store'),
            ],
        ]);
    }

    public function store(TempleHeroRequest $request): RedirectResponse
    {
        try {
            $adminId = Auth::guard('admin')->id();
            $payload = $this->mediaHelper->prepareHeroStorePayload($request);
            $model = $this->service->storeRecord(
                $payload,
                is_numeric($adminId) ? (int) $adminId : null,
            );

            return $this->redirectShowWithFlash('admin.temple-heroes.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple hero', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findRecord($id, true);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-heroes/show', [
            'item' => $this->service->formatRecord($record),
            ...$this->service->formOptions(),
            'urls' => [
                'index' => route('admin.temple-heroes.index'),
                'update' => route('admin.temple-heroes.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-heroes.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findRecord($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-heroes/delete', [
            'item' => $this->service->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-heroes.index'),
                'show' => route('admin.temple-heroes.show', ['id' => $id]),
                'delete' => route('admin.temple-heroes.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleHeroRequest $request, int $id): RedirectResponse
    {
        try {
            $record = $this->service->findRecord($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
            }

            $adminId = Auth::guard('admin')->id();
            $payload = $this->mediaHelper->prepareHeroUpdatePayload($request, $record->background_image);
            $changed = $this->service->updateRecord(
                $record,
                $payload,
                is_numeric($adminId) ? (int) $adminId : null,
            );

            return $this->redirectShowWithFlash(
                'admin.temple-heroes.show',
                $id,
                $changed ? 'success' : 'info',
                $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges'),
            );
        } catch (\Throwable $e) {
            Log::error('Failed to update temple hero', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findRecord($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
            }

            $adminId = Auth::guard('admin')->id();
            $this->service->deleteRecord($record, is_numeric($adminId) ? (int) $adminId : null);

            return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple hero', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
