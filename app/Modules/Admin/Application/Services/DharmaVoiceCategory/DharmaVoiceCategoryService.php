<?php

namespace App\Modules\Admin\Application\Services\DharmaVoiceCategory;

use App\Models\DharmaVoice as DharmaVoiceModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DharmaVoiceCategoryService
{
    protected DharmaVoiceCategoryRepositoryInterface $repository;

    public function __construct(DharmaVoiceCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return DharmaVoiceCategoryEntity[] */
    public function getAll(bool $onlyActive = false): array
    {
        return $this->repository->getAll($onlyActive);
    }

    /** @return DharmaVoiceCategoryEntity[] */
    public function getActive(): array
    {
        return $this->repository->getActive();
    }

    public function create(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity
    {
        return DB::transaction(function () use ($entity) {
            $displayOrder = $entity->getDisplayOrder();
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $entityToSave = DharmaVoiceCategoryEntity::create(
                code: $entity->getCode(),
                dharma_category_name: $entity->getDharmaCategoryName(),
                slug: $entity->getSlug(),
                description: $entity->getDescription(),
                display_order: $displayOrder,
                is_active: $entity->getIsActive(),
                created_by: $entity->getCreatedBy(),
                updated_by: $entity->getUpdatedBy(),
                version: 1
            );

            return $this->repository->create($entityToSave);
        });
    }

    public function findByCode(string $code): DharmaVoiceCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity
    {
        return DB::transaction(function () use ($entity) {
            $displayOrder = $entity->getDisplayOrder();
            if (empty($displayOrder) || $displayOrder <= 0) {
                $existing = $this->repository->findByCode($entity->getCode());
                $displayOrder = $existing->getDisplayOrder();
            }

            $entityToSave = DharmaVoiceCategoryEntity::update(
                id: $entity->getId(),
                code: $entity->getCode(),
                dharma_category_name: $entity->getDharmaCategoryName(),
                slug: $entity->getSlug(),
                description: $entity->getDescription(),
                display_order: $displayOrder,
                is_active: $entity->getIsActive(),
                updated_by: $entity->getUpdatedBy(),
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
     * Delete a category and cascade soft delete to associated voices safely.
     */
    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $entity = $this->repository->findByCode($code);
            if (! $entity) {
                throw new NotFoundException('Dharma voice category not found.');
            }

            // Cascade soft delete to child dharma voices
            DharmaVoiceModel::where('category_id', $entity->getId())->delete();

            return $this->repository->delete($code);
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

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }
}
