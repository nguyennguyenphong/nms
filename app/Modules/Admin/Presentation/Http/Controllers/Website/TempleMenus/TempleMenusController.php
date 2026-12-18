<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMenus;

use App\Helpers\DateTimeHelper;
use App\Models\TempleMenu;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleMenus\TempleMenuRequest;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleMenusController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'guardName' => 'guard_name',
        'guard_name' => 'guard_name',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly AdminMenuService $menuService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP, 'displayOrder', 'asc');
        $query = TempleMenu::query()->with(['parent:id,title', 'creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['title', 'slug', 'link', 'guard_name']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        $items = $query->paginate($filters['per_page'])
            ->through(fn (TempleMenu $item): array => $this->formatRecord($item));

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
                'system' => (int) ($counts?->system_count ?? 0),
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
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.temple-menus.index'),
                'store' => route('admin.temple-menus.store'),
            ],
        ]);
    }

    public function store(TempleMenuRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): TempleMenu {
                $record = new TempleMenu;
                $this->fillAttributes($record, $data);
                $record->created_by = $adminId;
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            $this->menuService->clearCache();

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
            'item' => $this->formatRecord($record),
            ...$this->formOptions($id),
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
        $guard = $this->guardDelete($record);
        if ($guard !== null) {
            return $guard;
        }

        /** @var TempleMenu $record */
        return Inertia::render('admin/temple-menus/delete', [
            'item' => $this->formatRecord($record),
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

            $this->fillAttributes($record, $request->validated());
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
            $guard = $this->guardDelete($record);
            if ($guard !== null) {
                return $guard;
            }

            /** @var TempleMenu $record */
            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });
            $this->menuService->clearCache();

            return $this->redirectIndexWithFlash('admin.temple-menus.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple menu', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    private function guardDelete(?TempleMenu $record): ?RedirectResponse
    {
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-menus.index', 'error', trans('admin.messages.notFound'));
        }
        if ((bool) $record->is_system) {
            return $this->redirectIndexWithFlash('admin.temple-menus.index', 'error', trans('admin.templeMenus.cannotDeleteSystem'));
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fillAttributes(TempleMenu $record, array $data): void
    {
        $parentDepth = $data['parent_id']
            ? (int) (TempleMenu::query()->whereKey($data['parent_id'])->value('depth') ?? 0) + 1
            : 0;

        $titlePayload = json_encode(array_filter([
            'vi' => $data['title_vi'],
            'en' => $data['title_en'] !== '' ? $data['title_en'] : $data['title_vi'],
            'zh' => $data['title_zh'] !== '' ? $data['title_zh'] : $data['title_vi'],
        ]), JSON_UNESCAPED_UNICODE);

        $record->fill([
            'title' => $titlePayload ?: $data['title_vi'],
            'slug' => $data['slug'] ?? null,
            'link' => $data['link'] ?? null,
            'icon' => $data['icon'] ?? null,
            'target' => $data['target'],
            'parent_id' => $data['parent_id'] ?? null,
            'display_order' => $data['display_order'],
            'depth' => $parentDepth,
            'guard_name' => $data['guard_name'],
            'visibility' => $data['visibility'],
            'type' => $data['type'],
            'reference_id' => $data['reference_id'] ?? null,
            'is_active' => (bool) $data['is_active'],
            'is_system' => (bool) $data['is_system'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(?int $excludeId = null): array
    {
        $parents = TempleMenu::query()
            ->when($excludeId !== null, static fn ($q) => $q->where('id', '!=', $excludeId))
            ->orderBy('guard_name')
            ->orderBy('display_order')
            ->get(['id', 'title', 'guard_name'])
            ->map(fn (TempleMenu $m): array => [
                'value' => (string) $m->id,
                'label' => "[{$m->guard_name}] ".$this->extractTitle($m->title, 'vi'),
            ])
            ->values()
            ->all();

        $mapOpt = static fn (array $vals): array => array_map(static fn (string $v): array => ['value' => $v, 'label' => $v], $vals);

        return [
            'parentOptions' => $parents,
            'guardOptions' => $mapOpt(TempleMenuRequest::VALID_GUARDS),
            'targetOptions' => $mapOpt(TempleMenuRequest::VALID_TARGETS),
            'visibilityOptions' => $mapOpt(TempleMenuRequest::VALID_VISIBILITIES),
            'typeOptions' => $mapOpt(TempleMenuRequest::VALID_TYPES),
        ];
    }

    private function extractTitle(mixed $raw, string $locale): string
    {
        if (is_array($raw)) {
            return (string) ($raw[$locale] ?? $raw['vi'] ?? '');
        }
        $decoded = json_decode((string) $raw, true);

        return is_array($decoded) ? (string) ($decoded[$locale] ?? $decoded['vi'] ?? '') : (string) $raw;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(TempleMenu $record): array
    {
        return [
            'id' => (int) $record->id,
            'title' => $this->extractTitle($record->title, app()->getLocale()),
            'title_vi' => $this->extractTitle($record->title, 'vi'),
            'title_en' => $this->extractTitle($record->title, 'en'),
            'title_zh' => $this->extractTitle($record->title, 'zh'),
            'slug' => $record->slug,
            'link' => $record->link,
            'icon' => $record->icon,
            'target' => $record->target,
            'parent_id' => $record->parent_id ? (string) $record->parent_id : null,
            'parent_title' => $record->parent ? $this->extractTitle($record->parent->title, app()->getLocale()) : null,
            'display_order' => (int) $record->display_order,
            'depth' => (int) $record->depth,
            'guard_name' => $record->guard_name,
            'visibility' => $record->visibility,
            'type' => $record->type,
            'reference_id' => $record->reference_id ? (string) $record->reference_id : null,
            'is_active' => (bool) $record->is_active,
            'is_system' => (bool) $record->is_system,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.temple-menus.show', ['id' => $record->id]),
                'deleteConfirmation' => $record->is_system ? null : route('admin.temple-menus.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
