<?php

namespace App\Modules\Admin\Application\Services\TempleGalleryCategory;

use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempleGalleryCategoryService
{
    public function __construct(
        protected TempleGalleryCategoryRepositoryInterface $repository
    ) {}

    public function getAll(bool $onlyActive = false): array
    {
        return $this->repository->getAll($onlyActive);
    }

    public function getActive(): array
    {
        return $this->repository->getActive();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findByCode(string $code): TempleGalleryCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    public function create(TempleGalleryCategoryDTO $dto): TempleGalleryCategoryEntity
    {
        return DB::transaction(function () use ($dto) {
            $this->validateParentDepth($dto->parent_id);

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $modelInstance = new TempleGalleryCategoryModel;
            $slug = ! empty($dto->slug)
                ? generate_unique_slug($modelInstance, $dto->slug)
                : generate_unique_slug($modelInstance, $dto->gallery_category_name);

            $depthLevel = $this->calculateDepthLevel($dto->parent_id);

            $entity = TempleGalleryCategoryEntity::create(
                code: ! empty($dto->code) ? $dto->code : null,
                parent_id: $dto->parent_id,
                slug: $slug,
                gallery_category_name: $dto->gallery_category_name,
                description: $dto->description,
                cover_image: $dto->cover_image,
                display_order: $displayOrder,
                is_active: $dto->is_active,
                depth_level: $depthLevel,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            return $this->repository->create($entity);
        });
    }

    public function update(TempleGalleryCategoryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existing = $this->repository->findByCode($dto->code);
            $modelInstance = TempleGalleryCategoryModel::where('code', $dto->code)->first() ?? new TempleGalleryCategoryModel;

            if ($dto->parent_id !== null) {
                // Prevent circular referencing to itself
                if ($existing->getId() && $dto->parent_id === $existing->getId()) {
                    throw new BusinessException('Không thể chọn chính danh mục này làm danh mục cha.');
                }

                // Prevent circular referencing to its descendants
                if ($existing->getId() && $this->isDescendantOf($dto->parent_id, $existing->getId())) {
                    throw new BusinessException('Không thể chọn danh mục con làm danh mục cha.');
                }

                // Validate maximum depth limit of 3 levels
                $this->validateSubtreeDepth($existing->getId(), $dto->parent_id);
            }

            $nameChanged = trim($existing->getGalleryCategoryName()) !== trim($dto->gallery_category_name);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();

            if ($slugManuallyChanged) {
                $slug = generate_unique_slug($modelInstance, $dto->slug);
            } elseif ($nameChanged || empty($dto->slug)) {
                $slug = generate_unique_slug($modelInstance, $dto->gallery_category_name);
            } else {
                $slug = $existing->getSlug();
            }

            $coverImage = $existing->getCoverImage();
            if ($dto->remove_cover_image) {
                if ($coverImage) {
                    $cleanPath = ltrim(str_replace('storage/', '', $coverImage), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $coverImage = null;
            } elseif ($dto->cover_image !== null) {
                if ($coverImage && $coverImage !== $dto->cover_image) {
                    $cleanPath = ltrim(str_replace('storage/', '', $coverImage), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $coverImage = $dto->cover_image;
            }

            if (! $this->hasChanges($existing, $dto, $slug, $coverImage)) {
                return new UpdateResult($existing, false);
            }

            $depthLevel = $this->calculateDepthLevel($dto->parent_id);

            $updatedEntity = new TempleGalleryCategoryEntity(
                id: $existing->getId(),
                code: $existing->getCode(),
                parent_id: $dto->parent_id,
                slug: $slug,
                gallery_category_name: $dto->gallery_category_name,
                description: $dto->description,
                cover_image: $coverImage,
                is_active: $dto->is_active,
                display_order: $dto->display_order,
                depth_level: $depthLevel,
                version: $dto->version,
                deleted_at: $existing->getDeletedAt(),
                created_at: $existing->getCreatedAt(),
                updated_at: now(),
                created_by: $existing->getCreatedBy(),
                updated_by: $dto->updated_by
            );

            $saved = $this->repository->update($updatedEntity);

            return new UpdateResult($saved, true);
        });
    }

    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $entity = $this->repository->findByCode($code);
            if ($entity->getId()) {
                // Unlink direct children to avoid orphaned hierarchy issues
                TempleGalleryCategoryModel::where('parent_id', $entity->getId())
                    ->update(['parent_id' => null]);
            }

            return $this->repository->delete($code);
        });
    }

    public function getTotalCategories(): int
    {
        return $this->repository->getTotalCategories();
    }

    public function getActiveCategories(): int
    {
        return $this->repository->getActiveCategories();
    }

    public function getHiddenCategories(): int
    {
        return $this->repository->getHiddenCategories();
    }

    public function getRootCategoriesCount(): int
    {
        return $this->repository->getRootCategoriesCount();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getChildCategories(int $parentId): array
    {
        return $this->repository->getChildCategories($parentId);
    }

    public function getAssociatedGalleries(int $categoryId): array
    {
        return $this->repository->getAssociatedGalleries($categoryId);
    }

    public function getAvailableParents(?int $excludeId = null): array
    {
        return $this->repository->getAvailableParents($excludeId);
    }

    /**
     * Calculate depth level (1, 2, or 3) based on parent_id.
     */
    public function calculateDepthLevel(?int $parentId): int
    {
        if (empty($parentId)) {
            return 1;
        }

        $parent = TempleGalleryCategoryModel::find($parentId);
        if (! $parent) {
            return 1;
        }

        if (empty($parent->parent_id)) {
            return 2;
        }

        return 3;
    }

    /**
     * Validate that the target parent does not exceed level 2 (so child won't exceed level 3).
     */
    protected function validateParentDepth(?int $parentId): void
    {
        if (empty($parentId)) {
            return;
        }

        $parent = TempleGalleryCategoryModel::find($parentId);
        if (! $parent) {
            return;
        }

        if ($parent->getDepthLevel() >= 3) {
            throw new BusinessException('Danh mục cha đã đạt cấp thứ 3. Hệ thống chỉ cho phép tối đa 3 cấp danh mục.');
        }
    }

    /**
     * Check if moving category to parent would cause any descendant to exceed level 3.
     */
    protected function validateSubtreeDepth(?int $categoryId, ?int $parentId): void
    {
        $parentDepth = $parentId ? $this->calculateDepthLevel($parentId) : 0;
        $maxSubtreeDepth = $categoryId ? $this->getSubtreeHeight($categoryId) : 1;

        if (($parentDepth + $maxSubtreeDepth) > 3) {
            throw new BusinessException('Cấu trúc phân cấp vượt quá giới hạn tối đa 3 cấp.');
        }
    }

    /**
     * Calculate maximum height of subtree starting from category.
     */
    protected function getSubtreeHeight(int $categoryId): int
    {
        $children = TempleGalleryCategoryModel::where('parent_id', $categoryId)->get();
        if ($children->isEmpty()) {
            return 1;
        }

        $maxChildHeight = 0;
        foreach ($children as $child) {
            $height = $this->getSubtreeHeight($child->id);
            if ($height > $maxChildHeight) {
                $maxChildHeight = $height;
            }
        }

        return 1 + $maxChildHeight;
    }

    /**
     * Check if a category is a descendant of another category.
     */
    protected function isDescendantOf(int $candidateId, int $ancestorId): bool
    {
        $current = TempleGalleryCategoryModel::find($candidateId);
        while ($current && $current->parent_id) {
            if ($current->parent_id === $ancestorId) {
                return true;
            }
            $current = TempleGalleryCategoryModel::find($current->parent_id);
        }

        return false;
    }

    protected function hasChanges(
        TempleGalleryCategoryEntity $existing,
        TempleGalleryCategoryDTO $dto,
        string $newSlug,
        ?string $newCoverImage
    ): bool {
        return $existing->getParentId() !== $dto->parent_id
            || trim($existing->getGalleryCategoryName()) !== trim($dto->gallery_category_name)
            || $existing->getSlug() !== $newSlug
            || (string) $existing->getDescription() !== (string) $dto->description
            || $existing->getCoverImage() !== $newCoverImage
            || (int) $existing->getIsActive() !== (int) $dto->is_active
            || (int) $existing->getDisplayOrder() !== (int) $dto->display_order;
    }
}
