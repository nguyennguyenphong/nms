<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleScripture;

use App\Models\TempleScripture as TempleScriptureModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Infrastructure\Jobs\ProcessTempleScriptureFile;
use App\Modules\Admin\Infrastructure\Jobs\ProcessTempleScriptureImage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempleScriptureService extends BaseService
{
    public const STATS_CACHE_KEY = 'temple_scripture_stats';

    public function __construct(
        protected TempleScriptureRepositoryInterface $repository,
        protected TempleScriptureCategoryRepositoryInterface $categoryRepository,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, totalDownloads: int, totalViews: int}
     */
    public function getStats(): array
    {
        /** @var array{total: int, active: int, hidden: int, deleted: int, totalDownloads: int, totalViews: int} $stats */
        $stats = $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );

        return $stats;
    }

    /**
     * Return active scripture categories ordered hierarchically with level (1..3).
     * Optionally includes $includeCategoryId if it is currently assigned to an existing record.
     *
     * @return array<int, array{id: int, parent_id: ?int, scripture_category_name: string, is_active: bool, level: int}>
     */
    public function getActiveCategoryOptions(?int $includeCategoryId = null): array
    {
        $categories = $this->categoryRepository->getAll();
        usort(
            $categories,
            static fn (TempleScriptureCategoryEntity $a, TempleScriptureCategoryEntity $b): int => [$a->getDisplayOrder(), $a->getId()] <=> [$b->getDisplayOrder(), $b->getId()]
        );

        $byId = [];
        $childrenMap = [];
        foreach ($categories as $category) {
            $id = $category->getId();
            $parentId = $category->getParentId();
            $byId[$id] = $category;
            $childrenMap[$parentId ?? 0][] = $id;
        }

        $options = [];
        $appendBranch = function (int $parentKey, int $level) use (&$appendBranch, &$options, $byId, $childrenMap, $includeCategoryId): void {
            foreach ($childrenMap[$parentKey] ?? [] as $id) {
                $category = $byId[$id] ?? null;
                if ($category === null) {
                    continue;
                }

                if ($category->getIsActive() || ($includeCategoryId !== null && $category->getId() === $includeCategoryId)) {
                    $options[] = [
                        'id' => $category->getId(),
                        'parent_id' => $category->getParentId(),
                        'scripture_category_name' => $category->getScriptureCategoryName(),
                        'is_active' => $category->getIsActive(),
                        'level' => min($level, 3),
                    ];
                }

                $appendBranch($id, $level + 1);
            }
        };

        $appendBranch(0, 1);

        return $options;
    }

    /**
     * @return array<int, TempleScriptureEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleScriptureDTO $dto): TempleScriptureEntity
    {
        return $this->transaction(function () use ($dto): TempleScriptureEntity {
            $this->ensureCategoryIsActive($dto->categoryId);

            $slugSource = ! empty($dto->slug) ? $dto->slug : $dto->title;
            $slug = generateSlug(new TempleScriptureModel, $slugSource);

            $entity = TempleScriptureEntity::create(
                categoryId: $dto->categoryId,
                title: $dto->title,
                slug: $slug,
                author: $dto->author,
                translator: $dto->translator,
                summary: $dto->summary,
                content: $dto->content,
                pdfUrl: $dto->pdfUrl,
                pdfFileSize: $dto->pdfFileSize,
                pdfPageCount: $dto->pdfPageCount,
                epubUrl: $dto->epubUrl,
                coverImage: $dto->coverImage,
                isFeatured: $dto->isFeatured,
                isPublic: $dto->isPublic,
                isDownloaded: $dto->isDownloaded ?? true,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy,
                categoryName: $dto->categoryName
            );

            $created = $this->repository->create($entity);
            $this->dispatchMediaJobs($dto, $created->getId());
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    public function findById(int $id): TempleScriptureEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleScriptureDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingEntity = $this->repository->findById((int) $dto->id);

            if ($existingEntity->getCategoryId() !== $dto->categoryId) {
                $this->ensureCategoryIsActive($dto->categoryId);
            }

            $slug = $this->resolveSlugForUpdate($existingEntity, $dto);

            if (! $this->hasChanges($existingEntity, $dto, $slug)) {
                return new UpdateResult($existingEntity, false);
            }

            $oldCover = $existingEntity->getCoverImage();
            $oldPdf = $existingEntity->getPdfUrl();
            $oldEpub = $existingEntity->getEpubUrl();

            $newCover = $this->resolveUpdatedPath($dto->coverImage, $oldCover);
            $newPdf = $this->resolveUpdatedPath($dto->pdfUrl, $oldPdf);
            $newEpub = $this->resolveUpdatedPath($dto->epubUrl, $oldEpub);

            $newPdfSize = $existingEntity->getPdfFileSize();
            $newPdfPageCount = $existingEntity->getPdfPageCount();
            if ($dto->pdfUrl && str_contains($dto->pdfUrl, 'temp')) {
                $newPdfSize = $dto->pdfFileSize ?? $existingEntity->getPdfFileSize();
            } elseif ($dto->pdfUrl === '') {
                $newPdfSize = null;
                $newPdfPageCount = null;
            }

            $entity = TempleScriptureEntity::update(
                id: $existingEntity->getId(),
                categoryId: $dto->categoryId,
                title: $dto->title,
                slug: $slug,
                author: $dto->author,
                translator: $dto->translator,
                summary: $dto->summary,
                content: $dto->content,
                pdfUrl: $newPdf,
                pdfFileSize: $newPdfSize,
                pdfPageCount: $newPdfPageCount,
                epubUrl: $newEpub,
                coverImage: $newCover,
                isFeatured: $dto->isFeatured,
                isPublic: $dto->isPublic,
                isDownloaded: $dto->isDownloaded ?? $existingEntity->getIsDownloaded(),
                version: $dto->version,
                updatedBy: $dto->updatedBy,
                categoryName: $dto->categoryName ?? $existingEntity->getCategoryName()
            );

            $updated = $this->repository->update($entity);
            $this->dispatchMediaJobs($dto, $updated->getId(), $oldCover, $oldPdf, $oldEpub);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return new UpdateResult($updated, true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalScriptures(): int
    {
        return $this->repository->getTotalScriptures();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    public function getTotalDownloads(): int
    {
        return $this->repository->getTotalDownloads();
    }

    public function getTotalViews(): int
    {
        return $this->repository->getTotalViews();
    }

    private function ensureCategoryIsActive(int $categoryId): void
    {
        $activeIds = array_column($this->getActiveCategoryOptions(), 'id');
        if (! in_array($categoryId, $activeIds, true)) {
            throw new BusinessException(trans('pages/templeScripture.inactiveCategory'));
        }
    }

    private function resolveSlugForUpdate(TempleScriptureEntity $existing, TempleScriptureDTO $dto): string
    {
        if (! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug()) {
            $model = new TempleScriptureModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->slug);
        }

        if (trim($existing->getTitle()) !== trim($dto->title)) {
            $model = new TempleScriptureModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->title);
        }

        return $existing->getSlug();
    }

    private function resolveUpdatedPath(?string $incoming, ?string $current): ?string
    {
        if ($incoming === '') {
            $this->deleteFileIfExisted($current);

            return null;
        }

        return $current;
    }

    private function dispatchMediaJobs(
        TempleScriptureDTO $dto,
        int $scriptureId,
        ?string $oldCover = null,
        ?string $oldPdf = null,
        ?string $oldEpub = null,
    ): void {
        if ($dto->coverImage && str_contains($dto->coverImage, 'temp')) {
            ProcessTempleScriptureImage::dispatchSync(
                tempPath: $dto->coverImage,
                templeScriptureId: $scriptureId,
                oldPath: $oldCover
            );
        }

        if ($dto->pdfUrl && str_contains($dto->pdfUrl, 'temp')) {
            ProcessTempleScriptureFile::dispatchSync(
                tempPath: $dto->pdfUrl,
                templeScriptureId: $scriptureId,
                fileType: 'pdf',
                oldPath: $oldPdf
            );
        }

        if ($dto->epubUrl && str_contains($dto->epubUrl, 'temp')) {
            ProcessTempleScriptureFile::dispatchSync(
                tempPath: $dto->epubUrl,
                templeScriptureId: $scriptureId,
                fileType: 'epub',
                oldPath: $oldEpub
            );
        }
    }

    private function deleteFileIfExisted(?string $path): void
    {
        if (! empty($path)) {
            $relativePath = ltrim(str_replace('storage/', '', $path), '/');
            if ($relativePath && Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }
        }
    }

    private function hasChanges(TempleScriptureEntity $entity, TempleScriptureDTO $dto, ?string $slug): bool
    {
        return $entity->getCategoryId() !== $dto->categoryId
            || trim($entity->getTitle()) !== trim($dto->title)
            || trim((string) $entity->getSlug()) !== trim((string) $slug)
            || trim((string) $entity->getAuthor()) !== trim((string) $dto->author)
            || trim((string) $entity->getTranslator()) !== trim((string) $dto->translator)
            || trim((string) $entity->getSummary()) !== trim((string) $dto->summary)
            || trim((string) $entity->getContent()) !== trim((string) $dto->content)
            || ($dto->pdfUrl === '' && $entity->getPdfUrl() !== null)
            || ($dto->pdfUrl !== null && $dto->pdfUrl !== '' && $entity->getPdfUrl() !== $dto->pdfUrl)
            || ($dto->epubUrl === '' && $entity->getEpubUrl() !== null)
            || ($dto->epubUrl !== null && $dto->epubUrl !== '' && $entity->getEpubUrl() !== $dto->epubUrl)
            || ($dto->coverImage === '' && $entity->getCoverImage() !== null)
            || ($dto->coverImage !== null && $dto->coverImage !== '' && $entity->getCoverImage() !== $dto->coverImage)
            || $entity->getIsFeatured() !== $dto->isFeatured
            || $entity->getIsPublic() !== $dto->isPublic
            || ($dto->isDownloaded !== null && $entity->getIsDownloaded() !== $dto->isDownloaded);
    }
}
