<?php

namespace App\Modules\Admin\Application\Services\TempleScriptureCategory;

use App\Models\TempleScriptureCategory;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempleScriptureCategoryService
{
    public function __construct(
        protected TempleScriptureCategoryRepositoryInterface $repository
    ) {}

    /** @return TempleScriptureCategoryEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function create(TempleScriptureCategoryDTO $dto): TempleScriptureCategoryEntity
    {
        return DB::transaction(function () use ($dto) {
            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $code = ! empty($dto->code) ? $dto->code : null;

            $modelInstance = new TempleScriptureCategory;
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generate_unique_slug($modelInstance, $dto->scripture_category_name);

            $entity = TempleScriptureCategoryEntity::create(
                code: $code,
                parent_id: $dto->parent_id,
                scripture_category_name: $dto->scripture_category_name,
                slug: $slug,
                icon: $dto->icon,
                description: $dto->description,
                display_order: $displayOrder,
                is_active: $dto->is_active,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            return $this->repository->create($entity);
        });
    }

    public function findByCode(string $code): TempleScriptureCategoryEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleScriptureCategoryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingModel = $this->repository->findByCode($dto->code);

            if (! $existingModel) {
                throw new NotFoundException('Not found temple scripture category by '.$dto->code);
            }

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $existingModel->getDisplayOrder();
            }

            $nameChanged = trim($existingModel->getScriptureCategoryName()) !== trim($dto->scripture_category_name);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existingModel->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($nameChanged || empty($dto->slug)) {
                $modelInstance = TempleScriptureCategory::where('code', $dto->code)->first();
                if ($modelInstance) {
                    $slug = generate_unique_slug($modelInstance, $dto->scripture_category_name);
                } else {
                    $slug = Str::slug($dto->scripture_category_name);
                }
            } else {
                $slug = $existingModel->getSlug();
            }

            if (! $this->hasChanges($existingModel, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existingModel, false);
            }

            $entity = TempleScriptureCategoryEntity::update(
                id: $existingModel->getId(),
                code: $dto->code,
                parent_id: $dto->parent_id,
                scripture_category_name: $dto->scripture_category_name,
                slug: $slug,
                icon: $dto->icon,
                description: $dto->description,
                display_order: $displayOrder,
                version: $dto->version,
                is_active: $dto->is_active,
                updated_by: $dto->updated_by
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }

    public function getTotalCategories(): int
    {
        return $this->repository->getTotalCategories();
    }

    public function getActiveTempleScriptureCategory(): int
    {
        return $this->repository->getActiveTempleScriptureCategory();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    public function getHiddenTempleScriptureCategory(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    private function hasChanges(TempleScriptureCategoryEntity $entity, TempleScriptureCategoryDTO $dto, int $displayOrder, ?string $slug): bool
    {
        return trim($entity->getScriptureCategoryName()) !== trim($dto->scripture_category_name)
            || trim((string) $entity->getSlug()) !== trim((string) $slug)
            || $entity->getParentId() !== $dto->parent_id
            || trim((string) $entity->getIcon()) !== trim((string) $dto->icon)
            || trim((string) $entity->getDescription()) !== trim((string) $dto->description)
            || (int) $entity->getIsActive() !== (int) $dto->is_active
            || (int) $entity->getDisplayOrder() !== (int) $displayOrder;
    }
}
