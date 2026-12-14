<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleScriptureCategory;

use App\Models\TempleScriptureCategory as TempleScriptureCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Service class handling business logic for temple scripture categories.
 */
class TempleScriptureCategoryService extends BaseService
{
    public const STATS_CACHE_KEY = 'temple_scripture_category_stats';

    public function __construct(
        protected TempleScriptureCategoryRepositoryInterface $repository,
        protected TempleScriptureCategoryHierarchyService $hierarchyService,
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
     * @return array<int, TempleScriptureCategoryEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findById(int $id): TempleScriptureCategoryEntity
    {
        return $this->repository->findById($id);
    }

    /**
     * @return array<int, array{id: int, parent_id: ?int, scripture_category_name: string, is_active: bool, level: int, can_be_parent: bool}>
     */
    public function getParentCategoryOptions(?int $excludeId = null): array
    {
        return $this->hierarchyService->getParentOptions($excludeId);
    }

    /**
     * @return array{
     *     childCategories: array<int, array{id: int, title: string}>,
     *     scriptures: array<int, array{id: int, title: string}>
     * }
     */
    public function getDeleteDependencies(int $id): array
    {
        return $this->repository->getDeleteDependencies($id);
    }

    public function create(TempleScriptureCategoryDTO $dto): TempleScriptureCategoryEntity
    {
        return $this->transaction(function () use ($dto): TempleScriptureCategoryEntity {
            $this->hierarchyService->validateParentHierarchy(null, $dto->parentId);

            $displayOrder = $this->resolveDisplayOrderForCreate($dto);
            $slugSource = ! empty($dto->slug) ? $dto->slug : $dto->scriptureCategoryName;
            $slug = generateSlug(new TempleScriptureCategoryModel, $slugSource);

            $entity = TempleScriptureCategoryEntity::create(
                scriptureCategoryName: $dto->scriptureCategoryName,
                options: [
                    'parent_id' => $dto->parentId,
                    'slug' => $slug,
                    'description' => $dto->description,
                    'display_order' => $displayOrder,
                    'is_active' => $dto->isActive,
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

    public function update(TempleScriptureCategoryDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById((int) $dto->id);

            $expectedVersion = $dto->version ?? $existing->getVersion();
            if ($expectedVersion !== $existing->getVersion()) {
                throw new ConcurrencyException(trans('admin.messages.concurrency'));
            }

            $this->hierarchyService->validateParentHierarchy($existing->getId(), $dto->parentId);

            $displayOrder = $this->resolveDisplayOrderForUpdate($existing, $dto);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->hasChanges($existing, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            $existing->applyUpdate(
                parentId: $dto->parentId,
                scriptureCategoryName: $dto->scriptureCategoryName,
                slug: $slug,
                description: $dto->description,
                displayOrder: $displayOrder,
                isActive: $dto->isActive,
                updatedBy: $dto->updatedBy,
                version: $expectedVersion,
            );

            $updated = $this->repository->update($existing);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Detach child categories, cascade soft delete to child scriptures, and delete category safely.
     */
    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $entity = $this->repository->findById($id);
            $this->repository->detachChildrenAndDeleteScriptures($entity->getId());

            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    private function resolveDisplayOrderForCreate(TempleScriptureCategoryDTO $dto): int
    {
        if ($dto->displayOrder !== null && $dto->displayOrder > 0) {
            return $dto->displayOrder;
        }

        return $this->repository->getMaxDisplayOrder() + 1;
    }

    private function resolveDisplayOrderForUpdate(
        TempleScriptureCategoryEntity $existing,
        TempleScriptureCategoryDTO $dto,
    ): int {
        if ($dto->displayOrder !== null && $dto->displayOrder > 0) {
            return $dto->displayOrder;
        }

        return $existing->getDisplayOrder();
    }

    private function resolveSlugForUpdate(
        TempleScriptureCategoryEntity $existing,
        TempleScriptureCategoryDTO $dto,
    ): ?string {
        if ($dto->slug !== null && Str::slug($dto->slug) !== $existing->getSlug()) {
            $model = new TempleScriptureCategoryModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->slug);
        }

        if (trim($existing->getScriptureCategoryName()) !== $dto->scriptureCategoryName) {
            $model = new TempleScriptureCategoryModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->scriptureCategoryName);
        }

        return $existing->getSlug();
    }

    private function hasChanges(
        TempleScriptureCategoryEntity $existing,
        TempleScriptureCategoryDTO $dto,
        int $displayOrder,
        ?string $slug,
    ): bool {
        $currentState = [
            'parent_id' => $existing->getParentId(),
            'scripture_category_name' => trim($existing->getScriptureCategoryName()),
            'slug' => (string) $existing->getSlug(),
            'description' => (string) $existing->getDescription(),
            'display_order' => $existing->getDisplayOrder(),
            'is_active' => $existing->getIsActive(),
        ];

        $nextState = [
            'parent_id' => $dto->parentId,
            'scripture_category_name' => $dto->scriptureCategoryName,
            'slug' => (string) $slug,
            'description' => (string) $dto->description,
            'display_order' => $displayOrder,
            'is_active' => $dto->isActive,
        ];

        return $currentState !== $nextState;
    }
}
