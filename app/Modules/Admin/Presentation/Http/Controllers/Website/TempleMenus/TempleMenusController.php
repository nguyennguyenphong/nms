<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMenus;

use App\Models\TempleMenu;
use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleMenus\TempleMenuRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleMenusController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly TempleMenuService $templeMenuService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = TempleMenu::query()->with(['parent:id,title', 'creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['title', 'slug', 'link', 'guard_name']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        $items = $query->paginate($filters['per_page'])
            ->through(fn (TempleMenu $item): array => $this->templeMenuService->formatRecord($item));

        $counts = TempleMenu::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count, SUM(CASE WHEN is_system = true THEN 1 ELSE 0 END) as system_count')
            ->first();

        return Inertia::render('admin/temple-menus/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'active' => (int) ($counts?->active_count ?? 0),
                'inactive' => (int) (($counts?->total ?? 0) - ($counts?->active_count ?? 0)),
            ],
            'urls' => [
                'index' => route('admin.temple-menus.index'),
                'create' => route('admin.temple-menus.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-menus/create', [
            ...$this->templeMenuService->formOptions(),
            'urls' => [
                'index' => route('admin.temple-menus.index'),
                'store' => route('admin.temple-menus.store'),
            ],
        ]);
    }

    public function store(TempleMenuRequest $request): RedirectResponse
    {
        try {
            $model = $this->templeMenuService->createMenu($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.temple-menus.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple menu', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = TempleMenu::query()->with(['parent:id,title', 'creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-menus.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-menus/show', [
            'item' => $this->templeMenuService->formatRecord($record),
            ...$this->templeMenuService->formOptions($id),
            'urls' => [
                'index' => route('admin.temple-menus.index'),
                'update' => route('admin.temple-menus.update', ['id' => $id]),
                'deleteConfirmation' => $record->is_system ? null : route('admin.temple-menus.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = TempleMenu::query()->whereKey($id)->first();
        $error = $this->templeMenuService->resolveDeleteError($record);
        if ($error !== null) {
            return $this->redirectIndexWithFlash('admin.temple-menus.index', 'error', $error);
        }

        /** @var TempleMenu $record */
        return Inertia::render('admin/temple-menus/delete', [
            'item' => $this->templeMenuService->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-menus.index'),
                'show' => route('admin.temple-menus.show', ['id' => $id]),
                'delete' => route('admin.temple-menus.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleMenuRequest $request, int $id): RedirectResponse
    {
        try {
            $record = TempleMenu::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-menus.index', 'error', trans('admin.messages.notFound'));
            }

            $updated = $this->templeMenuService->updateMenu($record, $request->validated(), Auth::guard('admin')->id());
            $flashType = $updated ? 'success' : 'info';
            $flashMessage = $updated ? trans('admin.messages.updated') : trans('admin.messages.noChanges');

            return $this->redirectShowWithFlash('admin.temple-menus.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update temple menu', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = TempleMenu::query()->whereKey($id)->first();
            $error = $this->templeMenuService->resolveDeleteError($record);
            if ($error !== null) {
                return $this->redirectIndexWithFlash('admin.temple-menus.index', 'error', $error);
            }

            /** @var TempleMenu $record */
            $this->templeMenuService->deleteMenu($record, Auth::guard('admin')->id());

            return $this->redirectIndexWithFlash('admin.temple-menus.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple menu', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
