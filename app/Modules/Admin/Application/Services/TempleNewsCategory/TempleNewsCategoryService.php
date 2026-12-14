<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNewsCategory;

use App\Models\TempleNews;
use App\Models\TempleNewsCategory as TempleNewsCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Service class handling business logic for temple news categories.
 */
class TempleNewsCategoryService extends BaseService
{
    public const STATS_CACHE_KEY = 'temple_news_category_stats';

    public function __construct(
        protected TempleNewsCategoryRepositoryInterface $repository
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
     * @return array<int, TempleNewsCategoryEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * @return array<int, TempleNewsCategoryEntity>
     */
    public function getActive(): array
    {
        return $this->repository->getActive();
    }

    /**
     * Retrieve paginated categories based on filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Find category by ID.
     */
    public function findById(int $id): TempleNewsCategoryEntity
    {
        return $this->repository->findById($id);
    }

    /**
     * Create a new temple news category within a database transaction.
     */
    public function create(TempleNewsCategoryDTO $dto): TempleNewsCategoryEntity
    {
        return $this->transaction(function () use ($dto): TempleNewsCategoryEntity {
            $displayOrder = $this->resolveDisplayOrderForCreate($dto);
            $slugSource = ! empty($dto->slug) ? (string) $dto->slug : (string) $dto->newsCategoryName;
            $slug = generateSlug(new TempleNewsCategoryModel, $slugSource);

            $entity = TempleNewsCategoryEntity::create(
                newsCategoryName: (string) $dto->newsCategoryName,
                options: [
                    'description' => $dto->description,
                    'is_active' => (bool) $dto->isActive,
                    'display_order' => $displayOrder,
                    'slug' => $slug,
                    'created_by' => $dto->createdBy,
                    'updated_by' => $dto->updatedBy,
                    'version' => 1,
                ]
            );

            $created = $this->repository->create($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    /**
     * Update an existing temple news category with optimistic lock verification.
     */
    public function update(TempleNewsCategoryDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingEntity = $this->repository->findById((int) $dto->id);

            $displayOrder = $this->resolveDisplayOrderForUpdate($existingEntity, $dto);
            $slug = $this->resolveSlugForUpdate($existingEntity, $dto);

            if (! $this->hasChanges($existingEntity, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existingEntity, false);
            }

            $existingEntity->applyUpdate(
                newsCategoryName: (string) $dto->newsCategoryName,
                description: $dto->description,
                isActive: (bool) $dto->isActive,
                displayOrder: $displayOrder,
                slug: $slug,
                updatedBy: $dto->updatedBy,
                version: $dto->version !== null ? (int) $dto->version : null,
            );

            $updated = $this->repository->update($existingEntity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a news category and cascade soft delete to associated news safely.
     */
    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $entity = $this->repository->findById($id);

            // Cascade soft delete to associated news in chunks to bound memory on large datasets
            TempleNews::query()
                ->where('category_id', $entity->getId())
                ->chunkById(100, function ($newsItems): void {
                    $newsItems->each(fn (TempleNews $news): ?bool => $news->delete());
                });

            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY, TempleNewsService::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    public function getTotalCategories(): int
    {
        return $this->getStats()['total'];
    }

    public function getTotalTempleNewsCategory(): int
    {
        return $this->getStats()['total'];
    }

    public function getActiveTempleNewsCategory(): int
    {
        return $this->getStats()['active'];
    }

    public function getHiddenTempleNewsCategory(): int
    {
        return $this->getStats()['hidden'];
    }

    public function getTotalDeletedData(): int
    {
        return $this->getStats()['deleted'];
    }

    private function resolveDisplayOrderForCreate(TempleNewsCategoryDTO $dto): int
    {
        if (! empty($dto->displayOrder) && (int) $dto->displayOrder > 0) {
            return (int) $dto->displayOrder;
        }

        return (int) $this->repository->getMaxDisplayOrder() + 1;
    }

    private function resolveDisplayOrderForUpdate(
        TempleNewsCategoryEntity $existingEntity,
        TempleNewsCategoryDTO $dto
    ): int {
        if (! empty($dto->displayOrder) && (int) $dto->displayOrder > 0) {
            return (int) $dto->displayOrder;
        }

        return $existingEntity->getDisplayOrder();
    }

    private function resolveSlugForUpdate(
        TempleNewsCategoryEntity $existingEntity,
        TempleNewsCategoryDTO $dto
    ): string {
        $nameChanged = trim($existingEntity->getNewsCategoryName()) !== trim((string) $dto->newsCategoryName);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug((string) $dto->slug) !== $existingEntity->getSlug();

        $slug = $existingEntity->getSlug() ?? '';

        if ($slugManuallyChanged) {
            $modelInstance = TempleNewsCategoryModel::query()->where('id', $dto->id)->first() ?? new TempleNewsCategoryModel;
            $slug = generateSlug($modelInstance, (string) $dto->slug);
        } elseif ($nameChanged || empty($dto->slug)) {
            $modelInstance = TempleNewsCategoryModel::query()->where('id', $dto->id)->first();
            $slug = $modelInstance
                ? generateSlug($modelInstance, (string) $dto->newsCategoryName)
                : Str::slug((string) $dto->newsCategoryName);
        }

        return $slug;
    }

    /**
     * Determine whether any persisted field has changed.
     */
    private function hasChanges(
        TempleNewsCategoryEntity $entity,
        TempleNewsCategoryDTO $dto,
        int $displayOrder,
        string $slug
    ): bool {
        return trim($entity->getNewsCategoryName()) !== trim((string) $dto->newsCategoryName)
            || $entity->getIsActive() !== (bool) $dto->isActive
            || $entity->getDisplayOrder() !== $displayOrder
            || (string) $entity->getDescription() !== (string) $dto->description
            || (string) $entity->getSlug() !== $slug;
    }
}
