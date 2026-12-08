<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DharmaVoice;

use App\Models\DharmaVoice as DharmaVoiceModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceRepositoryInterface;
use App\Modules\Admin\Application\DTOs\DharmaVoice\DharmaVoiceDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service class handling business logic for dharma voices.
 */
class DharmaVoiceService
{
    public const STATS_CACHE_KEY = 'dharma_voice_stats';

    public function __construct(
        protected DharmaVoiceRepositoryInterface $repository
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
     * @return array<int, DharmaVoiceEntity>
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

    public function findById(int $id): DharmaVoiceEntity
    {
        return $this->repository->findById($id);
    }

    public function create(DharmaVoiceDTO $dto): DharmaVoiceEntity
    {
        return DB::transaction(function () use ($dto): DharmaVoiceEntity {
            $slugSource = ! empty($dto->slug) ? $dto->slug : $dto->title;
            $slug = generateSlug(new DharmaVoiceModel, $slugSource);

            $entity = DharmaVoiceEntity::create(
                categoryId: $dto->categoryId,
                title: $dto->title,
                options: [
                    'monastic_id' => $dto->monasticId,
                    'monastic_name' => $dto->monasticName,
                    'slug' => $slug,
                    'description' => $dto->description,
                    'content' => $dto->content,
                    'type' => $dto->type,
                    'media_url' => $dto->mediaUrl,
                    'duration' => $dto->duration,
                    'is_featured' => $dto->isFeatured,
                    'status' => $dto->status,
                    'thumbnail' => $dto->thumbnail,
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

    public function update(DharmaVoiceDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById((int) $dto->id);

            $expectedVersion = $dto->version ?? $existing->getVersion();
            if ($expectedVersion !== $existing->getVersion()) {
                throw new ConcurrencyException(trans('admin.messages.concurrency'));
            }

            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->hasChanges($existing, $dto, $slug)) {
                return new UpdateResult($existing, false);
            }

            $existing->applyUpdate(
                categoryId: $dto->categoryId,
                monasticId: $dto->monasticId,
                monasticName: $dto->monasticName,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                content: $dto->content,
                type: $dto->type,
                mediaUrl: $dto->mediaUrl,
                duration: $dto->duration,
                isFeatured: $dto->isFeatured,
                status: $dto->status,
                thumbnail: $dto->thumbnail,
                updatedBy: $dto->updatedBy,
                version: $expectedVersion,
            );

            $updated = $this->repository->update($existing);
            Cache::forget(self::STATS_CACHE_KEY);

            return new UpdateResult($updated, true);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            $deleted = $this->repository->delete($id);
            Cache::forget(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    private function resolveSlugForUpdate(DharmaVoiceEntity $existing, DharmaVoiceDTO $dto): ?string
    {
        if ($dto->slug !== null && Str::slug($dto->slug) !== $existing->getSlug()) {
            $model = new DharmaVoiceModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->slug);
        }

        if (trim($existing->getTitle()) !== $dto->title) {
            $model = new DharmaVoiceModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->title);
        }

        return $existing->getSlug();
    }

    private function hasChanges(DharmaVoiceEntity $existing, DharmaVoiceDTO $dto, ?string $slug): bool
    {
        return $existing->getCategoryId() !== $dto->categoryId
            || $existing->getMonasticId() !== $dto->monasticId
            || (string) $existing->getMonasticName() !== (string) $dto->monasticName
            || trim($existing->getTitle()) !== $dto->title
            || (string) $existing->getSlug() !== (string) $slug
            || (string) $existing->getDescription() !== (string) $dto->description
            || (string) $existing->getContent() !== (string) $dto->content
            || $existing->getType() !== $dto->type
            || (string) $existing->getMediaUrl() !== (string) $dto->mediaUrl
            || $existing->getDuration() !== $dto->duration
            || $existing->getIsFeatured() !== $dto->isFeatured
            || $existing->getStatus() !== $dto->status
            || (string) $existing->getThumbnail() !== (string) $dto->thumbnail;
    }
}
