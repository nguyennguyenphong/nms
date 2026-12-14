<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RetreatCategory;

use App\Models\TempleRetreat as TempleRetreatModel;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class RetreatCategoryService extends BaseService
{
    public const STATS_CACHE_KEY = 'retreat_category_stats';

    public function __construct(
        protected RetreatCategoryRepositoryInterface $repository,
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

    /** @return array<int, RetreatCategoryEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(RetreatCategoryEntity $entity): RetreatCategoryEntity
    {
        return $this->transaction(function () use ($entity): RetreatCategoryEntity {
            $displayOrder = $entity->getDisplayOrder();
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $audit = $entity->getAudit();
            $entityToSave = RetreatCategoryEntity::create(
                retreatCategoryName: $entity->getRetreatCategoryName(),
                options: [
                    'display_order' => $displayOrder,
                    'is_active' => $entity->getIsActive(),
                    'created_by' => $audit->getCreatedBy(),
                    'updated_by' => $audit->getUpdatedBy(),
                    'slug' => $entity->getSlug(),
                    'description' => $entity->getDescription(),
                ],
            );

            $created = $this->repository->create($entityToSave);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    public function findById(int $id): RetreatCategoryEntity
    {
        return $this->repository->findById($id);
    }

    public function update(RetreatCategoryEntity $entity): RetreatCategoryEntity
    {
        return $this->transaction(function () use ($entity): RetreatCategoryEntity {
            $displayOrder = $entity->getDisplayOrder();
            if ($displayOrder <= 0) {
                $existing = $this->repository->findById($entity->getId());
                $displayOrder = $existing->getDisplayOrder();
                $entity->applyUpdate(
                    retreatCategoryName: $entity->getRetreatCategoryName(),
                    displayOrder: $displayOrder,
                    isActive: $entity->getIsActive(),
                    slug: $entity->getSlug(),
                    description: $entity->getDescription(),
                    updatedBy: $entity->getAudit()->getUpdatedBy(),
                    version: $entity->getVersion(),
                );
            }

            $updated = $this->repository->update($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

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
        return $this->transaction(function () use ($id): bool {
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
            $this->forgetCacheKeys(self::STATS_CACHE_KEY, RetreatService::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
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
