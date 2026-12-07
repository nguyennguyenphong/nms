<?php

namespace App\Modules\Admin\Application\Services\RetreatCategory;

use App\Models\TempleRetreat as TempleRetreatModel;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RetreatCategoryService
{
    public const STATS_CACHE_KEY = 'retreat_category_stats';

    protected RetreatCategoryRepositoryInterface $repository;

    public function __construct(RetreatCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        return Cache::remember(
            self::STATS_CACHE_KEY,
            now()->addMinutes(10),
            fn (): array => $this->repository->getStats()
        );
    }

    /** @return RetreatCategoryEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(RetreatCategoryEntity $entity): RetreatCategoryEntity
    {
        return DB::transaction(function () use ($entity) {
            $displayOrder = $entity->getDisplayOrder();
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $entityToSave = RetreatCategoryEntity::create(
                retreat_category_name: $entity->getRetreatCategoryName(),
                display_order: $displayOrder,
                is_active: $entity->getIsActive(),
                created_by: $entity->getCreatedBy(),
                updated_by: $entity->getUpdatedBy(),
                slug: $entity->getSlug(),
                description: $entity->getDescription(),
            );

            $created = $this->repository->create($entityToSave);
            Cache::forget(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    public function findById(int $id): RetreatCategoryEntity
    {
        return $this->repository->findById($id);
    }

    public function update(RetreatCategoryEntity $entity): RetreatCategoryEntity
    {
        return DB::transaction(function () use ($entity) {
            $displayOrder = $entity->getDisplayOrder();
            if (empty($displayOrder) || $displayOrder <= 0) {
                $existing = $this->repository->findById($entity->getId());
                $displayOrder = $existing->getDisplayOrder();
            }

            $entityToSave = RetreatCategoryEntity::update(
                id: $entity->getId(),
                retreat_category_name: $entity->getRetreatCategoryName(),
                display_order: $displayOrder,
                is_active: $entity->getIsActive(),
                updated_by: $entity->getUpdatedBy(),
                slug: $entity->getSlug(),
                version: $entity->getVersion(),
                description: $entity->getDescription(),
            );

            $updated = $this->repository->update($entityToSave);
            Cache::forget(self::STATS_CACHE_KEY);

            return $updated;
        });
    }

    public function getMaxDisplayOrder(): int
    {
        return $this->repository->getMaxDisplayOrder();
    }

    /**
     * Delete a retreat category and cascade soft delete to associated retreats safely.
     */
    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $entity = $this->repository->findById($id);
            if (! $entity) {
                throw new NotFoundException('Retreat category not found.');
            }

            // Cascade soft delete to associated retreats safely
            TempleRetreatModel::query()
                ->where('retreat_category_id', $entity->getId())
                ->get()
                ->each(fn (TempleRetreatModel $retreat): ?bool => $retreat->delete());

            $deleted = $this->repository->delete($id);
            Cache::forget(self::STATS_CACHE_KEY);
            Cache::forget(RetreatService::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalCategories(): int
    {
        return $this->repository->getTotalCategories();
    }

    public function getTotalActiveCategories(): int
    {
        return $this->repository->getTotalActiveCategories();
    }

    public function getTotalDeletedCategories(): int
    {
        return $this->repository->getTotalDeletedCategories();
    }

    public function getTotalHiddenCategories(): int
    {
        return $this->repository->getTotalHiddenCategories();
    }
}
