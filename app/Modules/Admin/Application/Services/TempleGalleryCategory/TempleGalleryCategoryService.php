<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGalleryCategory;

use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempleGalleryCategoryService extends BaseService
{
    public const STATS_CACHE_KEY = TempleGalleryCategoryStatsService::STATS_CACHE_KEY;

    public function __construct(
        protected TempleGalleryCategoryRepositoryInterface $repository,
        protected TempleGalleryCategoryMediaHelper $mediaHelper,
        protected ?TempleGalleryCategoryHierarchyService $hierarchyService = null,
        protected ?TempleGalleryCategoryStatsService $statsService = null,
    ) {
        $this->hierarchyService ??= new TempleGalleryCategoryHierarchyService;
        $this->statsService ??= new TempleGalleryCategoryStatsService($this->repository);
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        return $this->statsService->getStats();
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
            $this->hierarchyService->validateParentDepth($dto->parentId);

            $displayOrder = $dto->displayOrder > 0
                ? $dto->displayOrder
                : ($this->repository->getMaxDisplayOrder() + 1);

            $modelInstance = new TempleGalleryCategoryModel;
            $slugSource = ! empty($dto->slug) ? (string) $dto->slug : $dto->galleryCategoryName;
            $slug = generateSlug($modelInstance, $slugSource);
            $depthLevel = $this->hierarchyService->calculateDepthLevel($dto->parentId);

            $entity = TempleGalleryCategoryEntity::create(
                galleryCategoryName: $dto->galleryCategoryName,
                options: [
                    'parent_id' => $dto->parentId,
                    'slug' => $slug,
                    'description' => $dto->description,
                    'cover_image' => $dto->coverImage,
                    'display_order' => $displayOrder,
                    'is_active' => $dto->isActive,
                    'depth_level' => $depthLevel,
                    'created_by' => $dto->createdBy,
                    'updated_by' => $dto->updatedBy,
                ],
            );

            $created = $this->repository->create($entity);
            $this->statsService->forgetStats();

            $this->mediaHelper->dispatchSync(
                categoryId: $created->getId(),
                coverImage: $created->getCoverImage(),
                actorId: $dto->createdBy,
                name: $created->getGalleryCategoryName(),
            );

            return $created;
        });
    }

    public function update(TempleGalleryCategoryDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById((int) $dto->id);
            $this->hierarchyService->validateParentForUpdate($existing->getId(), $dto->parentId);

            $displayOrder = $dto->displayOrder > 0
                ? $dto->displayOrder
                : $existing->getDisplayOrder();

            $existingCoverImage = $existing->getCoverImage();
            $slug = $this->resolveSlugForUpdate($existing, $dto);
            $coverImage = $this->mediaHelper->determineCoverImage(
                $existingCoverImage,
                $dto->coverImage,
                $dto->removeCoverImage
            );

            if (! $this->hasChanges($existing, $dto, $slug, $coverImage, $displayOrder)) {
                return new UpdateResult($existing, false);
            }

            $existing->applyUpdate(
                parentId: $dto->parentId,
                galleryCategoryName: $dto->galleryCategoryName,
                description: $dto->description,
                coverImage: $coverImage,
                isActive: $dto->isActive,
                displayOrder: $displayOrder,
                depthLevel: $this->hierarchyService->calculateDepthLevel($dto->parentId),
                slug: $slug,
                updatedBy: $dto->updatedBy,
                version: $dto->version,
            );

            $saved = $this->repository->update($existing);
            $this->statsService->forgetStats();

            DB::afterCommit(function () use ($existingCoverImage, $coverImage): void {
                $this->mediaHelper->deleteReplacedCoverImage($existingCoverImage, $coverImage);
            });

            $this->mediaHelper->dispatchSync(
                categoryId: $saved->getId(),
                coverImage: $coverImage,
                actorId: $dto->updatedBy,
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
            $this->statsService->forgetStats();

            return $deleted;
        });
    }

    public function getRootCategoriesCount(): int
    {
        return $this->repository->getRootCategoriesCount();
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

    private function resolveSlugForUpdate(
        TempleGalleryCategoryEntity $existing,
        TempleGalleryCategoryDTO $dto
    ): string {
        $modelInstance = TempleGalleryCategoryModel::query()->where('id', $dto->id)->first() ?? new TempleGalleryCategoryModel;
        $nameChanged = trim($existing->getGalleryCategoryName()) !== trim($dto->galleryCategoryName);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug((string) $dto->slug) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            return generateSlug($modelInstance, (string) $dto->slug);
        }

        if ($nameChanged || empty($dto->slug)) {
            return generateSlug($modelInstance, $dto->galleryCategoryName);
        }

        return $existing->getSlug() ?? '';
    }

    private function hasChanges(
        TempleGalleryCategoryEntity $existing,
        TempleGalleryCategoryDTO $dto,
        string $newSlug,
        ?string $newCoverImage,
        int $displayOrder
    ): bool {
        return $existing->getParentId() !== $dto->parentId
            || trim($existing->getGalleryCategoryName()) !== trim($dto->galleryCategoryName)
            || $existing->getSlug() !== $newSlug
            || (string) $existing->getDescription() !== (string) $dto->description
            || $existing->getCoverImage() !== $newCoverImage
            || $existing->getIsActive() !== $dto->isActive
            || $existing->getDisplayOrder() !== $displayOrder;
    }
}
