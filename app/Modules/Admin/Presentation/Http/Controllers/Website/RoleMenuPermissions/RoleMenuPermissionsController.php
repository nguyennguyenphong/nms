<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RoleMenuPermissions;

use App\Helpers\DateTimeHelper;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\TempleMenu;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\RoleMenuPermissions\RoleMenuPermissionRequest;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class RoleMenuPermissionsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'roleId' => 'role_id',
        'menuId' => 'menu_id',
        'canView' => 'can_view',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly AdminMenuService $menuService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = RoleMenuPermission::query()->with(['role:id,role_name', 'menu:id,title,link,guard_name']);
        if ($filters['search'] !== null) {
            $pattern = '%'.mb_strtolower($filters['search']).'%';
            $query->where(static function ($q) use ($pattern): void {
                $q->whereHas('role', static fn ($r) => $r->whereRaw('LOWER(role_name) like ?', [$pattern]))
                    ->orWhereHas('menu', static fn ($m) => $m->whereRaw('LOWER(CAST(title AS TEXT)) like ?', [$pattern]));
            });
        }
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (RoleMenuPermission $item): array => $this->formatRecord($item));

        $counts = RoleMenuPermission::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true AND can_view = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return Inertia::render('admin/role-menu-permissions/index', [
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
                'index' => route('admin.role-menu-permissions.index'),
                'create' => route('admin.role-menu-permissions.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/role-menu-permissions/create', [
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.role-menu-permissions.index'),
                'store' => route('admin.role-menu-permissions.store'),
            ],
        ]);
    }

    public function store(RoleMenuPermissionRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(static function () use ($data, $adminId): RoleMenuPermission {
                $trashed = RoleMenuPermission::withTrashed()
                    ->where('role_id', $data['role_id'])
                    ->where('menu_id', $data['menu_id'])
                    ->whereNotNull('deleted_at')
                    ->first();

                $record = $trashed ?? new RoleMenuPermission;
                if ($trashed !== null) {
                    $trashed->restore();
                } else {
                    $record->created_by = $adminId;
                }
                $record->fill($data);
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            $this->menuService->clearCache();

            return $this->redirectShowWithFlash('admin.role-menu-permissions.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create role menu permission', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = RoleMenuPermission::query()->with(['role:id,role_name', 'menu:id,title,link,guard_name'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/role-menu-permissions/show', [
            'item' => $this->formatRecord($record),
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.role-menu-permissions.index'),
                'update' => route('admin.role-menu-permissions.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.role-menu-permissions.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = RoleMenuPermission::query()->with(['role:id,role_name', 'menu:id,title'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/role-menu-permissions/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.role-menu-permissions.index'),
                'show' => route('admin.role-menu-permissions.show', ['id' => $id]),
                'delete' => route('admin.role-menu-permissions.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(RoleMenuPermissionRequest $request, int $id): RedirectResponse
    {
        try {
            $record = RoleMenuPermission::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', trans('admin.messages.notFound'));
            }

            $record->fill($request->validated());
            $flashType = 'info';
            $flashMessage = trans('admin.messages.noChanges');
            if ($record->isDirty()) {
                DB::transaction(static function () use ($record): void {
                    $record->updated_by = Auth::guard('admin')->id();
                    $record->save();
                });
                $this->menuService->clearCache();
                $flashType = 'success';
                $flashMessage = trans('admin.messages.updated');
            }

            return $this->redirectShowWithFlash('admin.role-menu-permissions.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update role menu permission', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = RoleMenuPermission::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });
            $this->menuService->clearCache();

            return $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete role menu permission', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'roleOptions' => Role::query()->where('is_active', true)->orderBy('role_name')->get(['id', 'role_name'])->map(static fn (Role $r): array => ['value' => (string) $r->id, 'label' => $r->role_name])->values()->all(),
            'menuOptions' => TempleMenu::query()->where('guard_name', 'admin')->orderBy('display_order')->get(['id', 'title'])->map(fn (TempleMenu $m): array => ['value' => (string) $m->id, 'label' => $this->extractMenuTitle($m->title)])->values()->all(),
        ];
    }

    private function extractMenuTitle(mixed $raw): string
    {
        if (is_array($raw)) {
            return (string) ($raw[app()->getLocale()] ?? $raw['vi'] ?? '');
        }
        $decoded = json_decode((string) $raw, true);

        return is_array($decoded) ? (string) ($decoded[app()->getLocale()] ?? $decoded['vi'] ?? '') : (string) $raw;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(RoleMenuPermission $record): array
    {
        return [
            'id' => (int) $record->id,
            'role_id' => (string) $record->role_id,
            'role_name' => $record->role?->role_name,
            'menu_id' => (string) $record->menu_id,
            'menu_title' => $record->menu ? $this->extractMenuTitle($record->menu->title) : null,
            'can_view' => (bool) $record->can_view,
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.role-menu-permissions.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.role-menu-permissions.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
