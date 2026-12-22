<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleMenu;

use App\Helpers\DateTimeHelper;
use App\Models\TempleMenu;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use App\Modules\Admin\Presentation\Http\Requests\TempleMenus\TempleMenuRequest;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use Illuminate\Support\Facades\DB;

class TempleMenuService
{
    public function __construct(
        private readonly AdminMenuService $menuService,
    ) {}

    /**
     * Collect all descendant IDs of a menu node iteratively to prevent circular references.
     *
     * @return list<int>
     */
    public function getDescendantIds(int $menuId): array
    {
        $all = TempleMenu::query()->get(['id', 'parent_id'])->groupBy('parent_id');
        $descendants = [];
        $queue = [$menuId];

        while ($queue !== []) {
            $current = array_shift($queue);
            foreach ($all->get($current, collect()) as $child) {
                $childId = (int) $child->id;
                if (! in_array($childId, $descendants, true)) {
                    $descendants[] = $childId;
                    $queue[] = $childId;
                }
            }
        }

        return $descendants;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createMenu(array $data, ?int $adminId): TempleMenu
    {
        $record = DB::transaction(function () use ($data, $adminId): TempleMenu {
            $menu = new TempleMenu;
            $this->applyAttributes($menu, $data);
            $menu->created_by = $adminId;
            $menu->updated_by = $adminId;
            $menu->save();

            return $menu;
        });

        $this->menuService->clearCache();

        return $record;
    }

    public function create(TempleMenuEntity $entity): TempleMenuEntity
    {
        $menu = DB::transaction(static function () use ($entity): TempleMenu {
            return TempleMenu::query()->create([
                'title' => $entity->getTitle(),
                'slug' => $entity->getSlug(),
                'link' => $entity->getLink(),
                'icon' => $entity->getIcon(),
                'target' => $entity->getTarget(),
                'parent_id' => $entity->getParentId(),
                'display_order' => $entity->getDisplayOrder(),
                'depth' => $entity->getDepth(),
                'guard_name' => $entity->getGuardName(),
                'visibility' => $entity->getVisibility(),
                'type' => $entity->getType(),
                'reference_id' => $entity->getReferenceId(),
                'is_active' => $entity->getIsActive(),
                'is_system' => $entity->getIsSystem(),
                'created_by' => $entity->getCreatedBy(),
                'updated_by' => $entity->getUpdatedBy(),
            ]);
        });

        $this->menuService->clearCache();

        return TempleMenuEntity::reconstitute($menu->fresh()?->toArray() ?? $menu->toArray());
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateMenu(TempleMenu $record, array $data, ?int $adminId): bool
    {
        $oldDepth = (int) $record->depth;
        $this->applyAttributes($record, $data);

        if (! $record->isDirty()) {
            return false;
        }

        DB::transaction(function () use ($record, $adminId, $oldDepth): void {
            $record->updated_by = $adminId;
            $record->save();

            if ($oldDepth !== (int) $record->depth) {
                $this->syncDescendantDepths((int) $record->id, (int) $record->depth);
            }
        });

        $this->menuService->clearCache();

        return true;
    }

    public function deleteMenu(TempleMenu $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });

        $this->menuService->clearCache();
    }

    public function resolveDeleteError(?TempleMenu $record): ?string
    {
        $error = null;
        if ($record === null) {
            $error = trans('admin.messages.notFound');
        } elseif ((bool) $record->is_system) {
            $error = trans('admin.templeMenus.cannotDeleteSystem');
        } elseif ($record->children()->exists()) {
            $error = trans('admin.templeMenus.cannotDeleteHasChildren');
        }

        return $error;
    }

    /**
     * @return array<string, mixed>
     */
    public function formOptions(?int $excludeId = null): array
    {
        $excluded = $excludeId !== null ? [$excludeId, ...$this->getDescendantIds($excludeId)] : [];

        $parents = TempleMenu::query()
            ->when($excluded !== [], static fn ($q) => $q->whereNotIn('id', $excluded))
            ->orderBy('guard_name')
            ->orderBy('display_order')
            ->get(['id', 'title', 'guard_name'])
            ->map(fn (object $m): array => [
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

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(TempleMenu $record): array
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

    /**
     * @param  array<string, mixed>  $data
     */
    private function applyAttributes(TempleMenu $record, array $data): void
    {
        $parentDepth = $data['parent_id']
            ? (int) (TempleMenu::query()->whereKey($data['parent_id'])->value('depth') ?? 0) + 1
            : 0;

        $titlePayload = [
            'vi' => $data['title_vi'],
            'en' => $data['title_en'] !== '' ? $data['title_en'] : $data['title_vi'],
            'zh' => $data['title_zh'] !== '' ? $data['title_zh'] : $data['title_vi'],
        ];

        $record->fill([
            'title' => $titlePayload,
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

    private function syncDescendantDepths(int $parentId, int $parentDepth): void
    {
        $children = TempleMenu::query()->where('parent_id', $parentId)->get(['id', 'depth']);
        foreach ($children as $child) {
            $newDepth = $parentDepth + 1;
            $child->forceFill(['depth' => $newDepth])->save();
            $this->syncDescendantDepths((int) $child->id, $newDepth);
        }
    }

    private function extractTitle(mixed $raw, string $locale): string
    {
        if (is_array($raw)) {
            return (string) ($raw[$locale] ?? $raw['vi'] ?? reset($raw) ?: '');
        }
        $decoded = json_decode((string) $raw, true);

        if (! is_array($decoded)) {
            return (string) $raw;
        }

        $value = $decoded[$locale]
            ?? $decoded['vi']
            ?? reset($decoded)
            ?: '';

        return (string) $value;
    }
}
