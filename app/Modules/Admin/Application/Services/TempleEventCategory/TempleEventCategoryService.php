<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleEventCategory;

use App\Models\TempleEvent;
use App\Models\TempleEventCategory as TempleEventCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service class handling business logic for temple event categories.
 */
class TempleEventCategoryService
{
    public const STATS_CACHE_KEY = 'temple_event_category_stats';

    public function __construct(
        protected TempleEventCategoryRepositoryInterface $repository
    ) {}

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

    /**
     * @return array<int, TempleEventCategoryEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * @return array<int, TempleEventCategoryEntity>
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
    public function findById(int $id): TempleEventCategoryEntity
    {
        return $this->repository->findById($id);
    }

    /**
     * Create a new temple event category within a database transaction.
     */
    public function create(TempleEventCategoryDTO $dto): TempleEventCategoryEntity
    {
        return DB::transaction(function () use ($dto): TempleEventCategoryEntity {
            $displayOrder = $this->resolveDisplayOrderForCreate($dto);
            $slugSource = ! empty($dto->slug) ? (string) $dto->slug : (string) $dto->eventCategoryName;
            $slug = generateSlug(new TempleEventCategoryModel, $slugSource);

            $entity = TempleEventCategoryEntity::create(
                eventCategoryName: (string) $dto->eventCategoryName,
                options: [
                    'description' => $dto->description,
                    'is_active' => (bool) ($dto->isActive ?? true),
                    'display_order' => $displayOrder,
                    'slug' => $slug,
                    'created_by' => $dto->createdBy,
                    'updated_by' => $dto->updatedBy,
                    'version' => 1,
                ]
            );

            $created = $this->repository->create($entity);
            Cache::forget(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    /**
     * Update an existing temple event category with optimistic lock verification.
     */
    public function update(TempleEventCategoryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto): UpdateResult {
            $existingEntity = $this->repository->findById((int) $dto->id);

            if (! $existingEntity) {
                throw new NotFoundException('Temple event category record not found.');
            }

            $displayOrder = $this->resolveDisplayOrderForUpdate($existingEntity, $dto);
            $slug = $this->resolveSlugForUpdate($existingEntity, $dto);

            if (! $this->hasChanges($existingEntity, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existingEntity, false);
            }

            $existingEntity->applyUpdate(
                eventCategoryName: (string) $dto->eventCategoryName,
                description: $dto->description,
                isActive: (bool) $dto->isActive,
                displayOrder: $displayOrder,
                slug: $slug,
                updatedBy: $dto->updatedBy,
                version: $dto->version !== null ? (int) $dto->version : null,
            );

            $updated = $this->repository->update($existingEntity);
            Cache::forget(self::STATS_CACHE_KEY);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete an event category and cascade soft delete to associated events safely.
     */
    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            $entity = $this->repository->findById($id);

            if (! $entity) {
                throw new NotFoundException('Temple event category not found.');
            }

            // Cascade soft delete to associated events
            TempleEvent::query()
                ->where('event_category_id', $entity->getId())
                ->get()
                ->each(fn (TempleEvent $event): ?bool => $event->delete());

            $deleted = $this->repository->delete($id);
            Cache::forget(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    private function resolveDisplayOrderForCreate(TempleEventCategoryDTO $dto): int
    {
        if (! empty($dto->displayOrder) && (int) $dto->displayOrder > 0) {
            return (int) $dto->displayOrder;
        }

        return (int) $this->repository->getMaxDisplayOrder() + 1;
    }

    private function resolveDisplayOrderForUpdate(
        TempleEventCategoryEntity $existingEntity,
        TempleEventCategoryDTO $dto
    ): int {
        if (! empty($dto->displayOrder) && (int) $dto->displayOrder > 0) {
            return (int) $dto->displayOrder;
        }

        return $existingEntity->getDisplayOrder();
    }

    private function resolveSlugForUpdate(
        TempleEventCategoryEntity $existingEntity,
        TempleEventCategoryDTO $dto
    ): string {
        $nameChanged = trim($existingEntity->getEventCategoryName()) !== trim((string) $dto->eventCategoryName);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug((string) $dto->slug) !== $existingEntity->getSlug();

        $slug = $existingEntity->getSlug() ?? '';

        if ($slugManuallyChanged) {
            $modelInstance = TempleEventCategoryModel::query()->where('id', $dto->id)->first() ?? new TempleEventCategoryModel;
            $slug = generateSlug($modelInstance, (string) $dto->slug);
        } elseif ($nameChanged || empty($dto->slug)) {
            $modelInstance = TempleEventCategoryModel::query()->where('id', $dto->id)->first();
            $slug = $modelInstance
                ? generateSlug($modelInstance, (string) $dto->eventCategoryName)
                : Str::slug((string) $dto->eventCategoryName);
        }

        return $slug;
    }

    /**
     * Determine whether any persisted field has changed.
     */
    private function hasChanges(
        TempleEventCategoryEntity $entity,
        TempleEventCategoryDTO $dto,
        int $displayOrder,
        string $slug
    ): bool {
        return trim($entity->getEventCategoryName()) !== trim((string) $dto->eventCategoryName)
            || $entity->getIsActive() !== (bool) $dto->isActive
            || $entity->getDisplayOrder() !== $displayOrder
            || (string) $entity->getDescription() !== (string) $dto->description
            || (string) $entity->getSlug() !== $slug;
    }
}
