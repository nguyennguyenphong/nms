<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleRule;

use App\Modules\Admin\Application\Contracts\Repositories\TempleRuleRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleRule\TempleRuleDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class TempleRuleService extends BaseService
{
    /**
     * Summary of __construct
     */
    public function __construct(
        protected TempleRuleRepositoryInterface $repository
    ) {}

    /**
     * Get the single unique temple rule configuration.
     */
    public function get(): ?TempleRuleEntity
    {
        return $this->repository->get();
    }

    /**
     * Initialize the single temple configuration.
     *
     * @throws BusinessException
     */
    public function create(TempleRuleDTO $dto): TempleRuleEntity
    {
        return $this->transaction(function () use ($dto): TempleRuleEntity {
            // Business Rule: Restrict creation if the system record has already been initialized
            if ($this->repository->hasRecord()) {
                throw new BusinessException('Temple information record already exists. Use update instead.');
            }

            $entity = TempleRuleEntity::create(
                motto: $dto->motto,
                description: $dto->description,
                preamble: $dto->preamble,
                generalRegulations: $dto->generalRegulations,
                retreatantRules: $dto->retreatantRules,
                note: $dto->note,
                scheduleContent: $dto->scheduleContent,
                prohibitedItems: $dto->prohibitedItems,
                isActive: $dto->isActive,
                displayOrder: $dto->displayOrder,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy
            );

            $created = $this->repository->create($entity);

            return $created;
        });
    }

    /**
     * Summary of update
     */
    public function update(TempleRuleDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingEntity = $this->repository->get();

            if (! $existingEntity) {
                throw new NotFoundException('Temple information configuration record not found. Please initialize first.');
            }

            if (! $this->hasChanges($existingEntity, $dto)) {
                return new UpdateResult($existingEntity, false);
            }

            $entity = TempleRuleEntity::update(
                id: $existingEntity->getId(),
                motto: $dto->motto,
                description: $dto->description,
                preamble: $dto->preamble,
                generalRegulations: $dto->generalRegulations,
                retreatantRules: $dto->retreatantRules,
                note: $dto->note,
                scheduleContent: $dto->scheduleContent,
                prohibitedItems: $dto->prohibitedItems,
                isActive: $dto->isActive,
                displayOrder: $dto->displayOrder,
                version: $dto->version,
                updatedBy: $dto->updatedBy
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Summary of hasChanges
     */
    private function hasChanges(TempleRuleEntity $entity, TempleRuleDTO $dto): bool
    {
        return trim($entity->getMotto()) !== trim($dto->motto)
        || trim($entity->getDescription()) !== trim($dto->description)
        || trim($entity->getPreamble()) !== trim($dto->preamble)
        || trim($entity->getGeneralRegulations()) !== trim($dto->generalRegulations)
        || trim($entity->getRetreatantRules()) !== trim($dto->retreatantRules)
        || trim($entity->getNote()) !== trim($dto->note)
        || trim($entity->getScheduleContent()) !== trim($dto->scheduleContent)
        || trim($entity->getProhibitedItems()) !== trim($dto->prohibitedItems)
        || $entity->getIsActive() !== $dto->isActive
        || (int) $entity->getDisplayOrder() !== (int) $dto->displayOrder;
    }
}
