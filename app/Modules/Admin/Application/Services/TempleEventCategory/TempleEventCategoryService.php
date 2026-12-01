<?php

namespace App\Modules\Admin\Application\Services\TempleEventCategory;

use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventCategoryRepositoryInterface;
use App\Models\TempleEvent;
use App\Models\TempleEventCategory as TempleEventCategoryModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service class handling business logic for temple event categories.
 */
class TempleEventCategoryService
{
    public function __construct(
        protected TempleEventCategoryRepositoryInterface $repository
    ) {}

    public function getAll(bool $onlyActive = false): array
    {
        return $this->repository->getAll($onlyActive);
    }

    public function getActive(): array
    {
        return $this->repository->getActive();
    }

    /**
     * Retrieve paginated categories based on filters.
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Find category by unique public code.
     */
    public function findByCode(string $code): TempleEventCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    /**
     * Alias for findByCode for backwards compatibility.
     */
    public function getByCode(string $code): ?TempleEventCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    /**
     * Create a new temple event category within a database transaction.
     */
    public function create(TempleEventCategoryDTO $dto): TempleEventCategoryEntity
    {
        return DB::transaction(function () use ($dto) {
            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $code = ! empty($dto->code) ? $dto->code : null;

            $modelInstance = new TempleEventCategoryModel;
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generate_unique_slug($modelInstance, $dto->event_category_name);

            $entity = TempleEventCategoryEntity::create(
                code: $code,
                event_category_name: $dto->event_category_name,
                description: $dto->description,
                is_active: $dto->is_active,
                display_order: $displayOrder,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                slug: $slug,
                version: 1
            );

            return $this->repository->create($entity);
        });
    }

    /**
     * Update an existing temple event category with optimistic lock verification.
     */
    public function update(TempleEventCategoryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingEntity = $this->repository->findByCode($dto->code);

            if (! $existingEntity) {
                throw new NotFoundException('Temple event category record not found.');
            }

            $displayOrder = (! empty($dto->display_order) && $dto->display_order > 0)
                ? $dto->display_order
                : $existingEntity->getDisplayOrder();

            $nameChanged = trim($existingEntity->getEventCategoryName()) !== trim($dto->event_category_name);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existingEntity->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($nameChanged || empty($dto->slug)) {
                $modelInstance = TempleEventCategoryModel::where('code', $dto->code)->first();
                if ($modelInstance) {
                    $slug = generate_unique_slug($modelInstance, $dto->event_category_name);
                } else {
                    $slug = Str::slug($dto->event_category_name);
                }
            } else {
                $slug = $existingEntity->getSlug();
            }

            if (! $this->hasChanges($existingEntity, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existingEntity, false);
            }

            $entity = TempleEventCategoryEntity::update(
                id: $existingEntity->getId(),
                code: $dto->code,
                event_category_name: $dto->event_category_name,
                description: $dto->description,
                is_active: $dto->is_active,
                display_order: $displayOrder,
                updated_by: $dto->updated_by,
                slug: $slug,
                version: $dto->version
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete an event category and cascade soft delete to associated events safely.
     */
    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $entity = $this->repository->findByCode($code);

            if (! $entity) {
                throw new NotFoundException('Temple event category not found.');
            }

            // Cascade soft delete to associated events
            TempleEvent::query()
                ->where('event_category_id', $entity->getId())
                ->get()
                ->each(fn (TempleEvent $event) => $event->delete());

            return $this->repository->delete($code);
        });
    }

    /**
     * Determine whether any persisted field has changed.
     */
    private function hasChanges(
        TempleEventCategoryEntity $entity,
        TempleEventCategoryDTO $dto,
        int $displayOrder,
        ?string $slug
    ): bool {
        return trim($entity->getEventCategoryName()) !== trim($dto->event_category_name)
            || (int) $entity->getIsActive() !== (int) $dto->is_active
            || (int) $entity->getDisplayOrder() !== $displayOrder
            || (string) $entity->getDescription() !== (string) $dto->description
            || (string) $entity->getSlug() !== (string) $slug;
    }

    public function getTotalTempleEventCategory(): int
    {
        return $this->repository->getTotalTempleEventCategory();
    }

    public function getActiveTempleEventCategory(): int
    {
        return $this->repository->getActiveTempleEventCategory();
    }

    public function getInActiveTempleEventCategory(): int
    {
        return $this->repository->getInActiveTempleEventCategory();
    }

    public function getHiddenTempleEventCategory(): int
    {
        return $this->repository->getHiddenTempleEventCategory();
    }

    public function getTotalCategories(): int
    {
        return $this->getTotalTempleEventCategory();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->getHiddenTempleEventCategory();
    }
}
