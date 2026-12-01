<?php

namespace App\Modules\Admin\Application\Services\RetreatCategory;

use App\Models\TempleRetreat as TempleRetreatModel;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RetreatCategoryService
{
    protected RetreatCategoryRepositoryInterface $repository;

    public function __construct(RetreatCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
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
                slug: $entity->getSlug()
            );

            return $this->repository->create($entityToSave);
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
                version: $entity->getVersion()
            );

            return $this->repository->update($entityToSave);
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
            TempleRetreatModel::where('retreat_category_id', $entity->getId())->delete();

            return $this->repository->delete($id);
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
