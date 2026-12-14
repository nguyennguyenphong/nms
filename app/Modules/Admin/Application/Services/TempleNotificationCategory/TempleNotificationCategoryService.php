<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationCategory;

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory as TempleNotificationCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempleNotificationCategoryService extends BaseService
{
    public const STATS_CACHE_KEY = 'temple_notification_category_stats';

    public function __construct(
        protected TempleNotificationCategoryRepositoryInterface $repository,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        /** @var array{total: int, active: int, hidden: int, deleted: int} $stats */
        $stats = $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );

        return $stats;
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array
    {
        return $this->repository->getAll($onlyActive);
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getActive(): array
    {
        return $this->repository->getActive();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findById(int $id): TempleNotificationCategoryEntity
    {
        return $this->repository->findById($id);
    }

    public function create(TempleNotificationCategoryDTO $dto): TempleNotificationCategoryEntity
    {
        return $this->transaction(function () use ($dto): TempleNotificationCategoryEntity {
            $this->validateParentDepth($dto->parentId);

            $displayOrder = ($dto->displayOrder !== null && $dto->displayOrder > 0)
                ? $dto->displayOrder
                : ($this->repository->getMaxDisplayOrder() + 1);

            $modelInstance = new TempleNotificationCategoryModel;
            $slugSource = ! empty($dto->slug) ? (string) $dto->slug : $dto->notificationCategoryName;
            $slug = generateSlug($modelInstance, $slugSource);

            $entity = TempleNotificationCategoryEntity::create(
                notificationCategoryName: $dto->notificationCategoryName,
                options: [
                    'parent_id' => $dto->parentId,
                    'slug' => $slug,
                    'description' => $dto->description,
                    'display_order' => $displayOrder,
                    'is_active' => $dto->isActive,
                    'created_by' => $dto->createdBy,
                    'updated_by' => $dto->updatedBy,
                    'depth_level' => $this->calculateDepthLevel($dto->parentId),
                ],
            );

            $created = $this->repository->create($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    public function update(TempleNotificationCategoryDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById((int) $dto->id);
            $this->validateParentForUpdate($existing->getId(), $dto->parentId);

            $displayOrder = ($dto->displayOrder !== null && $dto->displayOrder > 0)
                ? $dto->displayOrder
                : $existing->getDisplayOrder();

            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->hasChanges($existing, $dto, $slug, $displayOrder)) {
                return new UpdateResult($existing, false);
            }

            $existing->applyUpdate(
                parentId: $dto->parentId,
                notificationCategoryName: $dto->notificationCategoryName,
                description: $dto->description,
                isActive: $dto->isActive,
                displayOrder: $displayOrder,
                depthLevel: $this->calculateDepthLevel($dto->parentId),
                slug: $slug,
                updatedBy: $dto->updatedBy,
                version: $dto->version,
            );

            $saved = $this->repository->update($existing);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return new UpdateResult($saved, true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $entity = $this->repository->findById($id);
            if ($entity->getId()) {
                TempleNotificationCampaign::query()
                    ->where('notification_category_id', $entity->getId())
                    ->delete();

                TempleNotificationCategoryModel::query()
                    ->where('parent_id', $entity->getId())
                    ->update([
                        'parent_id' => null,
                        'version' => DB::raw('version + 1'),
                    ]);
            }

            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getAvailableParents(?int $excludeId = null): array
    {
        return $this->repository->getAvailableParents($excludeId);
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getChildCategories(int $parentId): array
    {
        return $this->repository->getChildCategories($parentId);
    }

    /**
     * @return list<array{id: int, title: string}>
     */
    public function getAssociatedCampaigns(int $categoryId): array
    {
        return $this->repository->getAssociatedCampaigns($categoryId);
    }

    public function calculateDepthLevel(?int $parentId): int
    {
        if (empty($parentId)) {
            return 1;
        }

        $depth = 1;
        $visited = [];
        $currentId = $parentId;

        while ($currentId && ! in_array($currentId, $visited, true)) {
            $visited[] = $currentId;
            $parent = TempleNotificationCategoryModel::query()->find($currentId);
            if (! $parent) {
                break;
            }
            $depth++;
            $currentId = $parent->parent_id ? (int) $parent->parent_id : null;
        }

        return $depth;
    }

    private function validateParentForUpdate(int $categoryId, ?int $parentId): void
    {
        if ($parentId === null) {
            return;
        }

        if ($parentId === $categoryId) {
            throw new BusinessException('Không thể chọn chính danh mục này làm danh mục cha.');
        }

        if ($this->isDescendantOf($parentId, $categoryId)) {
            throw new BusinessException('Không thể chọn danh mục con làm danh mục cha.');
        }

        $this->validateSubtreeDepth($categoryId, $parentId);
    }

    private function resolveSlugForUpdate(
        TempleNotificationCategoryEntity $existing,
        TempleNotificationCategoryDTO $dto,
    ): string {
        $modelInstance = TempleNotificationCategoryModel::query()->where('id', $dto->id)->first()
            ?? new TempleNotificationCategoryModel;
        $nameChanged = trim($existing->getNotificationCategoryName()) !== trim($dto->notificationCategoryName);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug((string) $dto->slug) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            return generateSlug($modelInstance, (string) $dto->slug);
        }

        if ($nameChanged || empty($dto->slug)) {
            return generateSlug($modelInstance, $dto->notificationCategoryName);
        }

        return $existing->getSlug() ?? '';
    }

    protected function validateParentDepth(?int $parentId): void
    {
        if (empty($parentId)) {
            return;
        }

        if ($this->calculateDepthLevel($parentId) > 3) {
            throw new BusinessException('Danh mục cha đã đạt cấp thứ 3. Hệ thống chỉ cho phép tối đa 3 cấp danh mục.');
        }
    }

    protected function validateSubtreeDepth(?int $categoryId, ?int $parentId): void
    {
        $parentDepth = $parentId ? ($this->calculateDepthLevel($parentId) - 1) : 0;
        $maxSubtreeDepth = $categoryId ? $this->getSubtreeHeight($categoryId) : 1;

        if (($parentDepth + $maxSubtreeDepth) > 3) {
            throw new BusinessException('Cấu trúc phân cấp vượt quá giới hạn tối đa 3 cấp.');
        }
    }

    protected function getSubtreeHeight(int $categoryId): int
    {
        $children = TempleNotificationCategoryModel::query()->where('parent_id', $categoryId)->get();
        if ($children->isEmpty()) {
            return 1;
        }

        $maxChildHeight = 0;
        foreach ($children as $child) {
            $maxChildHeight = max($maxChildHeight, $this->getSubtreeHeight((int) $child->id));
        }

        return 1 + $maxChildHeight;
    }

    protected function isDescendantOf(int $candidateId, int $ancestorId): bool
    {
        $current = TempleNotificationCategoryModel::query()->find($candidateId);
        while ($current && $current->parent_id) {
            if ((int) $current->parent_id === $ancestorId) {
                return true;
            }
            $current = TempleNotificationCategoryModel::query()->find($current->parent_id);
        }

        return false;
    }

    protected function hasChanges(
        TempleNotificationCategoryEntity $existing,
        TempleNotificationCategoryDTO $dto,
        string $newSlug,
        int $displayOrder,
    ): bool {
        return $existing->getParentId() !== $dto->parentId
            || trim($existing->getNotificationCategoryName()) !== trim($dto->notificationCategoryName)
            || $existing->getSlug() !== $newSlug
            || (string) $existing->getDescription() !== (string) $dto->description
            || $existing->getIsActive() !== $dto->isActive
            || $existing->getDisplayOrder() !== $displayOrder;
    }
}
