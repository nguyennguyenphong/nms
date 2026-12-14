<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGalleryCategory;

use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempleGalleryCategoryService extends BaseService
{
    public const STATS_CACHE_KEY = 'temple_gallery_category_stats';

    public function __construct(
        protected TempleGalleryCategoryRepositoryInterface $repository,
        protected TempleGalleryCategoryMediaHelper $mediaHelper,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        return $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );
    }

    /**
     * @return list<TempleGalleryCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array
    {
        return $this->repository->getAll($onlyActive);
    }

    /**
     * @return list<TempleGalleryCategoryEntity>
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

    public function findById(int $id): TempleGalleryCategoryEntity
    {
        return $this->repository->findById($id);
    }

    public function create(TempleGalleryCategoryDTO $dto): TempleGalleryCategoryEntity
    {
        return $this->transaction(function () use ($dto): TempleGalleryCategoryEntity {
            $this->validateParentDepth($dto->parent_id);

            $displayOrder = $dto->display_order > 0
                ? $dto->display_order
                : ($this->repository->getMaxDisplayOrder() + 1);

            $modelInstance = new TempleGalleryCategoryModel;
            $slugSource = ! empty($dto->slug) ? (string) $dto->slug : $dto->gallery_category_name;
            $slug = generateSlug($modelInstance, $slugSource);

            $depthLevel = $this->calculateDepthLevel($dto->parent_id);

            $entity = TempleGalleryCategoryEntity::create(
                galleryCategoryName: $dto->gallery_category_name,
                options: [
                    'parent_id' => $dto->parent_id,
                    'slug' => $slug,
                    'description' => $dto->description,
                    'cover_image' => $dto->cover_image,
                    'display_order' => $displayOrder,
                    'is_active' => $dto->is_active,
                    'depth_level' => $depthLevel,
                    'created_by' => $dto->created_by,
                    'updated_by' => $dto->updated_by,
                ],
            );

            $created = $this->repository->create($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            $this->mediaHelper->dispatchSync(
                categoryId: $created->getId(),
                coverImage: $created->getCoverImage(),
                actorId: $dto->created_by,
                name: $created->getGalleryCategoryName(),
            );

            return $created;
        });
    }

    public function update(TempleGalleryCategoryDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById((int) $dto->id);
            $this->validateParentForUpdate($existing->getId(), $dto->parent_id);

            $displayOrder = $dto->display_order > 0
                ? $dto->display_order
                : $existing->getDisplayOrder();

            $existingCoverImage = $existing->getCoverImage();
            $slug = $this->resolveSlugForUpdate($existing, $dto);
            $coverImage = $this->mediaHelper->determineCoverImage(
                $existingCoverImage,
                $dto->cover_image,
                $dto->remove_cover_image
            );

            if (! $this->hasChanges($existing, $dto, $slug, $coverImage, $displayOrder)) {
                return new UpdateResult($existing, false);
            }

            $existing->applyUpdate(
                parentId: $dto->parent_id,
                galleryCategoryName: $dto->gallery_category_name,
                description: $dto->description,
                coverImage: $coverImage,
                isActive: $dto->is_active,
                displayOrder: $displayOrder,
                depthLevel: $this->calculateDepthLevel($dto->parent_id),
                slug: $slug,
                updatedBy: $dto->updated_by,
                version: $dto->version,
            );

            $saved = $this->repository->update($existing);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            DB::afterCommit(function () use ($existingCoverImage, $coverImage): void {
                $this->mediaHelper->deleteReplacedCoverImage($existingCoverImage, $coverImage);
            });

            $this->mediaHelper->dispatchSync(
                categoryId: $saved->getId(),
                coverImage: $coverImage,
                actorId: $dto->updated_by,
                name: $saved->getGalleryCategoryName(),
            );

            return new UpdateResult($saved, true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $entity = $this->repository->findById($id);
            if ($entity->getId()) {
                // Unlink direct children to avoid orphaned hierarchy issues
                TempleGalleryCategoryModel::query()
                    ->where('parent_id', $entity->getId())
                    ->update(['parent_id' => null]);
            }

            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    public function getTotalCategories(): int
    {
        return $this->getStats()['total'];
    }

    public function getActiveCategories(): int
    {
        return $this->getStats()['active'];
    }

    public function getHiddenCategories(): int
    {
        return $this->getStats()['hidden'];
    }

    public function getRootCategoriesCount(): int
    {
        return $this->repository->getRootCategoriesCount();
    }

    public function getTotalDeletedData(): int
    {
        return $this->getStats()['deleted'];
    }

    /**
     * @return list<TempleGalleryCategoryEntity>
     */
    public function getChildCategories(int $parentId): array
    {
        return $this->repository->getChildCategories($parentId);
    }

    /**
     * @return list<array{id: int, title: string}>
     */
    public function getAssociatedGalleries(int $categoryId): array
    {
        return $this->repository->getAssociatedGalleries($categoryId);
    }

    /**
     * @return list<TempleGalleryCategoryEntity>
     */
    public function getAvailableParents(?int $excludeId = null): array
    {
        return $this->repository->getAvailableParents($excludeId);
    }

    public function calculateDepthLevel(?int $parentId): int
    {
        if (empty($parentId)) {
            return 1;
        }

        $parent = TempleGalleryCategoryModel::query()->find($parentId);
        if (! $parent) {
            return 1;
        }

        return empty($parent->parent_id) ? 2 : 3;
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
        TempleGalleryCategoryEntity $existing,
        TempleGalleryCategoryDTO $dto
    ): string {
        $modelInstance = TempleGalleryCategoryModel::query()->where('id', $dto->id)->first() ?? new TempleGalleryCategoryModel;
        $nameChanged = trim($existing->getGalleryCategoryName()) !== trim($dto->gallery_category_name);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug((string) $dto->slug) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            return generateSlug($modelInstance, (string) $dto->slug);
        }

        if ($nameChanged || empty($dto->slug)) {
            return generateSlug($modelInstance, $dto->gallery_category_name);
        }

        return $existing->getSlug() ?? '';
    }

    protected function validateParentDepth(?int $parentId): void
    {
        if (empty($parentId)) {
            return;
        }

        $parent = TempleGalleryCategoryModel::query()->find($parentId);
        if ($parent && $parent->getDepthLevel() >= 3) {
            throw new BusinessException('Danh mục cha đã đạt cấp thứ 3. Hệ thống chỉ cho phép tối đa 3 cấp danh mục.');
        }
    }

    protected function validateSubtreeDepth(?int $categoryId, ?int $parentId): void
    {
        $parentDepth = $parentId ? $this->calculateDepthLevel($parentId) : 0;
        $maxSubtreeDepth = $categoryId ? $this->getSubtreeHeight($categoryId) : 1;

        if (($parentDepth + $maxSubtreeDepth) > 3) {
            throw new BusinessException('Cấu trúc phân cấp vượt quá giới hạn tối đa 3 cấp.');
        }
    }

    protected function getSubtreeHeight(int $categoryId): int
    {
        $children = TempleGalleryCategoryModel::query()->where('parent_id', $categoryId)->get();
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
        $current = TempleGalleryCategoryModel::query()->find($candidateId);
        while ($current && $current->parent_id) {
            if ((int) $current->parent_id === $ancestorId) {
                return true;
            }
            $current = TempleGalleryCategoryModel::query()->find($current->parent_id);
        }

        return false;
    }

    protected function hasChanges(
        TempleGalleryCategoryEntity $existing,
        TempleGalleryCategoryDTO $dto,
        string $newSlug,
        ?string $newCoverImage,
        int $displayOrder
    ): bool {
        return $existing->getParentId() !== $dto->parent_id
            || trim($existing->getGalleryCategoryName()) !== trim($dto->gallery_category_name)
            || $existing->getSlug() !== $newSlug
            || (string) $existing->getDescription() !== (string) $dto->description
            || $existing->getCoverImage() !== $newCoverImage
            || $existing->getIsActive() !== $dto->is_active
            || $existing->getDisplayOrder() !== $displayOrder;
    }
}
