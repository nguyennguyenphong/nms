<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleHero;

use App\Helpers\DateTimeHelper;
use App\Models\RoleMenuPermission;
use App\Models\TempleHero;
use App\Models\TempleMenu;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHeroRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use App\Modules\Admin\Presentation\Http\Requests\TempleHeroes\TempleHeroRequest;
use App\Modules\User\Application\Services\Hero\TempleHeroDisplayService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TempleHeroService extends BaseService
{
    public function __construct(
        protected TempleHeroRepositoryInterface $repository,
        private readonly TempleHeroDisplayService $heroDisplayService,
        private readonly TempleHeroMediaHelper $mediaHelper,
    ) {}

    /** @return array<int, TempleHeroEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleHeroEntity $entity): TempleHeroEntity
    {
        return $this->transaction(fn (): TempleHeroEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleHeroEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleHeroEntity $entity): TempleHeroEntity
    {
        return $this->transaction(fn (): TempleHeroEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, perPage: int}  $filters
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function paginateAndFormat(array $filters, callable $applySearch): LengthAwarePaginator
    {
        $query = TempleHero::query()
            ->with(['menu:id,title', 'creator:id,username', 'updater:id,username']);

        $applySearch($query, $filters['search'], ['title', 'slug', 'source_type']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderByDesc('id');

        return $query->paginate($filters['perPage'])
            ->through(fn (TempleHero $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, active: int, inactive: int, deleted: int}
     */
    public function stats(): array
    {
        $counts = TempleHero::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        $total = (int) ($counts?->total ?? 0);
        $active = (int) ($counts?->active_count ?? 0);
        $deleted = (int) TempleHero::onlyTrashed()->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => max(0, $total - $active),
            'deleted' => $deleted,
        ];
    }

    public function findRecord(int $id, bool $withRelations = false): ?TempleHero
    {
        /** @var Builder<TempleHero> $query */
        $query = TempleHero::query();

        if ($withRelations) {
            $query->with(['menu:id,title', 'creator:id,username', 'updater:id,username']);
        }

        return $query->whereKey($id)->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function storeRecord(array $data, ?int $adminId): TempleHero
    {
        return DB::transaction(function () use ($data, $adminId): TempleHero {
            $trashed = TempleHero::withTrashed()
                ->where('slug', $data['slug'])
                ->whereNotNull('deleted_at')
                ->lockForUpdate()
                ->first();

            $record = $trashed ?? new TempleHero;
            if ($trashed !== null) {
                $trashed->restore();
            } else {
                $record->created_by = $adminId;
            }

            $record->fill($data);
            $record->updated_by = $adminId;
            $record->save();

            DB::afterCommit(function () use ($record, $adminId): void {
                $this->heroDisplayService->clearCache();
                $this->mediaHelper->dispatchHeroMediaSync(
                    $record->id,
                    $record->background_image,
                    $adminId,
                    $record->title,
                );
            });

            return $record;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateRecord(TempleHero $record, array $data, ?int $adminId): bool
    {
        $record->fill($data);
        if (! $record->isDirty()) {
            return false;
        }

        DB::transaction(function () use ($record, $adminId): void {
            $record->updated_by = $adminId;
            $record->save();

            DB::afterCommit(function () use ($record, $adminId): void {
                $this->heroDisplayService->clearCache();
                $this->mediaHelper->dispatchHeroMediaSync(
                    $record->id,
                    $record->background_image,
                    $adminId,
                    $record->title,
                );
            });
        });

        return true;
    }

    public function deleteRecord(TempleHero $record, ?int $adminId): void
    {
        DB::transaction(function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();

            DB::afterCommit(fn () => $this->heroDisplayService->clearCache());
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        $roleMenuIds = RoleMenuPermission::query()
            ->where('can_view', true)
            ->where('is_active', true)
            ->whereHas('role', static fn (Builder $q) => $q
                ->whereIn('role_name', ['buddhist', 'user'])
                ->where('is_active', true))
            ->pluck('menu_id');

        $menuRows = TempleMenu::query()
            ->where('is_active', true)
            ->where('guard_name', 'web')
            ->when($roleMenuIds->isNotEmpty(), static fn (Builder $q) => $q->whereIn('id', $roleMenuIds))
            ->orderBy('depth')
            ->orderBy('display_order')
            ->orderBy('id')
            ->get(['id', 'parent_id', 'title', 'link']);

        $byId = $menuRows->keyBy('id');

        $menus = $menuRows
            ->map(static function (object $m) use ($byId): array {
                $title = is_array($m->title) ? (string) ($m->title['vi'] ?? '') : (string) $m->title;
                $parent = $m->parent_id !== null ? $byId->get($m->parent_id) : null;
                $parentTitle = $parent instanceof TempleMenu
                    ? (is_array($parent->title) ? (string) ($parent->title['vi'] ?? '') : (string) $parent->title)
                    : '';
                $label = $parentTitle !== '' ? "{$parentTitle} / {$title}" : $title;

                return [
                    'value' => (string) $m->id,
                    'label' => $m->link ? "{$label} ({$m->link})" : $label,
                ];
            })
            ->values()
            ->all();

        $heroModeOptions = array_map(
            static fn (string $mode): array => [
                'value' => $mode,
                'label' => trans("admin.templeHeroes.heroModes.{$mode}"),
            ],
            TempleHero::HERO_MODES,
        );

        $sourceTypeOptions = array_map(
            static fn (string $sourceType): array => [
                'value' => $sourceType,
                'label' => trans("admin.templeHeroes.sourceTypes.{$sourceType}"),
            ],
            TempleHeroRequest::VALID_SOURCE_TYPES,
        );

        return [
            'menuOptions' => $menus,
            'heroModeOptions' => $heroModeOptions,
            'sourceTypeOptions' => $sourceTypeOptions,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(TempleHero $record): array
    {
        $menuTitle = $record->menu?->title;
        $menuName = is_array($menuTitle)
            ? (string) ($menuTitle['vi'] ?? '')
            : ($menuTitle !== null ? (string) $menuTitle : null);

        return [
            'id' => (int) $record->id,
            'title' => $record->title,
            'slug' => $record->slug,
            'menu_id' => $record->menu_id !== null ? (string) $record->menu_id : null,
            'menu_name' => $menuName,
            'display_type' => (int) ($record->display_type ?? 1),
            'hero_mode' => $record->hero_mode ?: 'image_text',
            'description' => $record->description,
            'background_image' => $record->background_image,
            'background_color' => $record->background_color ?: '#7c2d12',
            'text_color' => $record->text_color ?: '#ffffff',
            'cta_text' => $record->cta_text,
            'cta_link' => $record->cta_link,
            'overlay_opacity' => (int) ($record->overlay_opacity ?? 40),
            'marquee_speed' => (int) ($record->marquee_speed ?? 30),
            'autoplay_interval' => (int) ($record->autoplay_interval ?? 5000),
            'display_order' => (int) ($record->display_order ?? 0),
            'items' => is_array($record->items) ? $record->items : [],
            'source_type' => $record->source_type ?: 'manual',
            'source_limit' => (int) ($record->source_limit ?? 5),
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.temple-heroes.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-heroes.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
