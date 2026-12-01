<?php

namespace App\Modules\Admin\Application\Services\TempleNotificationCategory;

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory as TempleNotificationCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempleNotificationCategoryService
{
    public function __construct(
        protected TempleNotificationCategoryRepositoryInterface $repository
    ) {}

    /** @return TempleNotificationCategoryEntity[] */
    public function getAll(bool $onlyActive = false): array
    {
        return $this->repository->getAll($onlyActive);
    }

    public function getActive(): array
    {
        return $this->repository->getActive();
    }

    /** @return TempleNotificationCategoryEntity[] */
    public function getAvailableParents(?int $excludeId = null): array
    {
        return $this->repository->getAvailableParents($excludeId);
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function create(TempleNotificationCategoryDTO $dto): TempleNotificationCategoryEntity
    {
        return DB::transaction(function () use ($dto) {
            $this->validateParentDepth($dto->parent_id);

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $code = ! empty($dto->code) ? $dto->code : null;
            $modelInstance = new TempleNotificationCategoryModel;
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generate_unique_slug($modelInstance, $dto->notification_category_name);

            $entity = TempleNotificationCategoryEntity::create(
                code: $code,
                parent_id: $dto->parent_id,
                notification_category_name: $dto->notification_category_name,
                slug: $slug,
                icon: $dto->icon,
                description: $dto->description,
                display_order: $displayOrder,
                is_active: $dto->is_active,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            return $this->repository->create($entity);
        });
    }

    public function findByCode(string $code): TempleNotificationCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleNotificationCategoryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingEntity = $this->repository->findByCode($dto->code);

            if (! $existingEntity) {
                throw new NotFoundException('Temple notification category record not found.');
            }

            if ($dto->parent_id !== null) {
                if ($dto->parent_id === $existingEntity->getId()) {
                    throw new BusinessException('Không thể chọn chính danh mục này làm danh mục cha.');
                }

                if ($existingEntity->getId() && $this->isDescendantOf($dto->parent_id, $existingEntity->getId())) {
                    throw new BusinessException('Không thể chọn danh mục con làm danh mục cha.');
                }

                $this->validateSubtreeDepth($existingEntity->getId(), $dto->parent_id);
            }

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $existingEntity->getDisplayOrder();
            }

            $nameChanged = trim($existingEntity->getNotificationCategoryName()) !== trim($dto->notification_category_name);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existingEntity->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($nameChanged || empty($dto->slug)) {
                $modelInstance = TempleNotificationCategoryModel::where('code', $dto->code)->first();
                if ($modelInstance) {
                    $slug = generate_unique_slug($modelInstance, $dto->notification_category_name);
                } else {
                    $slug = Str::slug($dto->notification_category_name);
                }
            } else {
                $slug = $existingEntity->getSlug();
            }

            if (! $this->hasChanges($existingEntity, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existingEntity, false);
            }

            $entity = TempleNotificationCategoryEntity::update(
                id: $existingEntity->getId(),
                code: $dto->code,
                parent_id: $dto->parent_id,
                notification_category_name: $dto->notification_category_name,
                slug: $slug,
                icon: $dto->icon,
                description: $dto->description,
                display_order: $displayOrder,
                version: $dto->version,
                is_active: $dto->is_active,
                updated_by: $dto->updated_by
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Soft delete a category's campaigns and detach its child categories before deletion.
     */
    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $entity = $this->repository->findByCode($code);

            if (! $entity) {
                throw new NotFoundException('Temple notification category not found.');
            }

            TempleNotificationCampaign::query()
                ->where('notification_category_id', $entity->getId())
                ->get()
                ->each(fn (TempleNotificationCampaign $campaign) => $campaign->delete());

            TempleNotificationCategoryModel::query()
                ->where('parent_id', $entity->getId())
                ->get()
                ->each(function (TempleNotificationCategoryModel $child): void {
                    $child->parent_id = null;
                    $child->version = (int) $child->version + 1;
                    $child->updated_by = Auth::id();
                    $child->save();
                });

            return $this->repository->delete($code);
        });
    }

    /**
     * Determine whether any persisted field has changed.
     */
    private function hasChanges(
        TempleNotificationCategoryEntity $entity,
        TempleNotificationCategoryDTO $dto,
        int $displayOrder,
        ?string $slug
    ): bool {
        return trim($entity->getNotificationCategoryName()) !== trim($dto->notification_category_name)
            || trim((string) $entity->getSlug()) !== trim((string) $slug)
            || $entity->getParentId() !== $dto->parent_id
            || trim((string) $entity->getIcon()) !== trim((string) $dto->icon)
            || trim((string) $entity->getDescription()) !== trim((string) $dto->description)
            || (int) $entity->getIsActive() !== (int) $dto->is_active
            || (int) $entity->getDisplayOrder() !== (int) $displayOrder;
    }

    public function getTotalTempleNotificationCategory(): int
    {
        return $this->repository->getTotalTempleNotificationCategory();
    }

    public function getActiveTempleNotificationCategory(): int
    {
        return $this->repository->getActiveTempleNotificationCategory();
    }

    public function getInActiveTempleNotificationCategory(): int
    {
        return $this->repository->getInActiveTempleNotificationCategory();
    }

    public function getHiddenTempleNotificationCategory(): int
    {
        return $this->repository->getHiddenTempleNotificationCategory();
    }

    public function getTotalCategories(): int
    {
        return $this->getTotalTempleNotificationCategory();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->getHiddenTempleNotificationCategory();
    }

    private function calculateDepthLevel(?int $parentId): int
    {
        $depth = 0;
        $visited = [];

        while ($parentId !== null) {
            if (in_array($parentId, $visited, true)) {
                throw new BusinessException('Cấu trúc phân cấp danh mục không hợp lệ.');
            }

            $visited[] = $parentId;
            $parent = TempleNotificationCategoryModel::query()->find($parentId);

            if ($parent === null) {
                throw new BusinessException('Danh mục cha được chọn không tồn tại.');
            }

            $depth++;
            $parentId = $parent->parent_id;
        }

        return $depth;
    }

    private function validateParentDepth(?int $parentId): void
    {
        if ($parentId !== null && $this->calculateDepthLevel($parentId) >= 3) {
            throw new BusinessException('Danh mục cha đã đạt cấp thứ 3. Hệ thống chỉ cho phép tối đa 3 cấp danh mục.');
        }
    }

    private function validateSubtreeDepth(?int $categoryId, ?int $parentId): void
    {
        $parentDepth = $parentId !== null ? $this->calculateDepthLevel($parentId) : 0;
        $subtreeHeight = $categoryId !== null ? $this->getSubtreeHeight($categoryId) : 1;

        if ($parentDepth + $subtreeHeight > 3) {
            throw new BusinessException('Cấu trúc phân cấp vượt quá giới hạn tối đa 3 cấp.');
        }
    }

    private function getSubtreeHeight(int $categoryId, array $visited = []): int
    {
        if (in_array($categoryId, $visited, true)) {
            return 0;
        }

        $visited[] = $categoryId;
        $childIds = TempleNotificationCategoryModel::query()
            ->where('parent_id', $categoryId)
            ->pluck('id');

        if ($childIds->isEmpty()) {
            return 1;
        }

        $maximumChildHeight = 0;
        foreach ($childIds as $childId) {
            $maximumChildHeight = max(
                $maximumChildHeight,
                $this->getSubtreeHeight((int) $childId, $visited)
            );
        }

        return 1 + $maximumChildHeight;
    }

    private function isDescendantOf(int $candidateId, int $ancestorId): bool
    {
        $visited = [];
        $candidate = TempleNotificationCategoryModel::query()->find($candidateId);

        while ($candidate !== null && $candidate->parent_id !== null) {
            if ((int) $candidate->parent_id === $ancestorId) {
                return true;
            }

            if (in_array((int) $candidate->parent_id, $visited, true)) {
                return false;
            }

            $visited[] = (int) $candidate->parent_id;
            $candidate = TempleNotificationCategoryModel::query()->find($candidate->parent_id);
        }

        return false;
    }
}
