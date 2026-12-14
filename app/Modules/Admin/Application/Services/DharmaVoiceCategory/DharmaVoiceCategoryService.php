<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DharmaVoiceCategory;

use App\Models\DharmaVoice as DharmaVoiceModel;
use App\Models\DharmaVoiceCategory as DharmaVoiceCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceCategoryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\DharmaVoiceCategory\DharmaVoiceCategoryDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Service class handling business logic for dharma voice categories.
 */
class DharmaVoiceCategoryService extends BaseService
{
    public const STATS_CACHE_KEY = 'dharma_voice_category_stats';

    public function __construct(
        protected DharmaVoiceCategoryRepositoryInterface $repository
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        /** @var array{total: int, active: int, hidden: int, deleted: int} */
        return $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );
    }

    /**
     * @return array<int, DharmaVoiceCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array
    {
        return $this->repository->getAll($onlyActive);
    }

    /**
     * @return array<int, DharmaVoiceCategoryEntity>
     */
    public function getActive(): array
    {
        return $this->repository->getActive();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findById(int $id): DharmaVoiceCategoryEntity
    {
        return $this->repository->findById($id);
    }

    public function create(DharmaVoiceCategoryDTO $dto): DharmaVoiceCategoryEntity
    {
        return $this->transaction(function () use ($dto): DharmaVoiceCategoryEntity {
            $displayOrder = $this->resolveDisplayOrderForCreate($dto);
            $slugSource = ! empty($dto->slug) ? $dto->slug : $dto->dharmaCategoryName;
            $slug = generateSlug(new DharmaVoiceCategoryModel, $slugSource);

            $entity = DharmaVoiceCategoryEntity::create(
                dharmaCategoryName: $dto->dharmaCategoryName,
                options: [
                    'description' => $dto->description,
                    'is_active' => $dto->isActive,
                    'display_order' => $displayOrder,
                    'slug' => $slug,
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

    public function update(DharmaVoiceCategoryDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById((int) $dto->id);

            $expectedVersion = $dto->version ?? $existing->getVersion();
            if ($expectedVersion !== null && $existing->getVersion() !== null && $existing->getVersion() !== $expectedVersion) {
                throw new ConcurrencyException(trans('admin.messages.concurrency'));
            }

            $displayOrder = $this->resolveDisplayOrderForUpdate($existing, $dto);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->hasChanges($existing, $dto, $displayOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            $existing->applyUpdate(
                dharmaCategoryName: $dto->dharmaCategoryName,
                description: $dto->description,
                isActive: $dto->isActive,
                displayOrder: $displayOrder,
                slug: $slug,
                updatedBy: $dto->updatedBy,
                version: $expectedVersion,
            );

            $updated = $this->repository->update($existing);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a category and cascade soft delete to associated voices safely.
     */
    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $entity = $this->repository->findById($id);

            DharmaVoiceModel::query()
                ->where('category_id', $entity->getId())
                ->get()
                ->each(fn (DharmaVoiceModel $voice): ?bool => $voice->delete());

            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    private function resolveDisplayOrderForCreate(DharmaVoiceCategoryDTO $dto): int
    {
        if ($dto->displayOrder !== null && $dto->displayOrder > 0) {
            return $dto->displayOrder;
        }

        return $this->repository->getMaxDisplayOrder() + 1;
    }

    private function resolveDisplayOrderForUpdate(DharmaVoiceCategoryEntity $existing, DharmaVoiceCategoryDTO $dto): int
    {
        if ($dto->displayOrder !== null && $dto->displayOrder > 0) {
            return $dto->displayOrder;
        }

        return $existing->getDisplayOrder();
    }

    private function resolveSlugForUpdate(DharmaVoiceCategoryEntity $existing, DharmaVoiceCategoryDTO $dto): ?string
    {
        if ($dto->slug !== null && Str::slug($dto->slug) !== $existing->getSlug()) {
            $model = new DharmaVoiceCategoryModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->slug);
        }

        if (trim($existing->getDharmaCategoryName()) !== $dto->dharmaCategoryName) {
            $model = new DharmaVoiceCategoryModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->dharmaCategoryName);
        }

        return $existing->getSlug();
    }

    private function hasChanges(
        DharmaVoiceCategoryEntity $existing,
        DharmaVoiceCategoryDTO $dto,
        int $displayOrder,
        ?string $slug,
    ): bool {
        return trim($existing->getDharmaCategoryName()) !== $dto->dharmaCategoryName
            || $existing->getDisplayOrder() !== $displayOrder
            || $existing->getIsActive() !== $dto->isActive
            || (string) $existing->getDescription() !== (string) $dto->description
            || (string) $existing->getSlug() !== (string) $slug;
    }
}
