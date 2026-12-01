<?php

namespace App\Modules\Admin\Application\Services\TempleNewsCategory;

use App\Models\TempleNews;
use App\Models\TempleNewsCategory as TempleNewsCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service class handling business logic for temple news categories.
 */
class TempleNewsCategoryService
{
    public function __construct(
        protected TempleNewsCategoryRepositoryInterface $repository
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
    public function findByCode(string $code): TempleNewsCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    /**
     * Alias for findByCode for backwards compatibility.
     */
    public function getByCode(string $code): ?TempleNewsCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    /**
     * Create a new temple news category within a database transaction.
     */
    public function create(TempleNewsCategoryDTO $dto): TempleNewsCategoryEntity
    {
        return DB::transaction(function () use ($dto) {
            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $code = ! empty($dto->code) ? $dto->code : null;

            $modelInstance = new TempleNewsCategoryModel;
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generate_unique_slug($modelInstance, $dto->news_category_name);

            $entity = TempleNewsCategoryEntity::create(
                code: $code,
                news_category_name: $dto->news_category_name,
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
     * Update an existing temple news category with optimistic lock verification.
     */
    public function update(TempleNewsCategoryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingEntity = $this->repository->findByCode($dto->code);

            if (! $existingEntity) {
                throw new NotFoundException('Temple news category record not found.');
            }

            $displayOrder = (! empty($dto->display_order) && $dto->display_order > 0)
                ? $dto->display_order
                : $existingEntity->getDisplayOrder();

            $nameChanged = trim((string) $existingEntity->getNewsCategoryName()) !== trim($dto->news_category_name);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existingEntity->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($nameChanged || empty($dto->slug)) {
                $modelInstance = TempleNewsCategoryModel::where('code', $dto->code)->first();
                if ($modelInstance) {
                    $slug = generate_unique_slug($modelInstance, $dto->news_category_name);
                } else {
                    $slug = Str::slug($dto->news_category_name);
                }
            } else {
                $slug = $existingEntity->getSlug();
            }

            if (! $this->hasChanges($existingEntity, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existingEntity, false);
            }

            $entity = TempleNewsCategoryEntity::update(
                id: $existingEntity->getId(),
                code: $dto->code,
                news_category_name: $dto->news_category_name,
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
     * Delete a news category and cascade soft delete to associated news safely.
     */
    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $entity = $this->repository->findByCode($code);

            if (! $entity) {
                throw new NotFoundException('Temple news category not found.');
            }

            // Cascade soft delete to associated news
            TempleNews::query()
                ->where('category_id', $entity->getId())
                ->get()
                ->each(fn (TempleNews $news) => $news->delete());

            return $this->repository->delete($code);
        });
    }

    /**
     * Determine whether any persisted field has changed.
     */
    private function hasChanges(
        TempleNewsCategoryEntity $entity,
        TempleNewsCategoryDTO $dto,
        int $displayOrder,
        ?string $slug
    ): bool {
        return trim((string) $entity->getNewsCategoryName()) !== trim($dto->news_category_name)
            || (int) $entity->getIsActive() !== (int) $dto->is_active
            || (int) $entity->getDisplayOrder() !== $displayOrder
            || (string) $entity->getDescription() !== (string) $dto->description
            || (string) $entity->getSlug() !== (string) $slug;
    }

    public function getTotalTempleNewsCategory(): int
    {
        return $this->repository->getTotalTempleNewsCategory();
    }

    public function getActiveTempleNewsCategory(): int
    {
        return $this->repository->getActiveTempleNewsCategory();
    }

    public function getInActiveTempleNewsCategory(): int
    {
        return $this->repository->getInActiveTempleNewsCategory();
    }

    public function getHiddenTempleNewsCategory(): int
    {
        return $this->repository->getHiddenTempleNewsCategory();
    }

    public function getTotalCategories(): int
    {
        return $this->getTotalTempleNewsCategory();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->getHiddenTempleNewsCategory();
    }
}
