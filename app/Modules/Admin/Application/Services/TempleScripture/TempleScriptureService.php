<?php

namespace App\Modules\Admin\Application\Services\TempleScripture;

use App\Models\TempleScripture as TempleScriptureModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Jobs\ProcessTempleScriptureFile;
use App\Modules\Admin\Infrastructure\Jobs\ProcessTempleScriptureImage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempleScriptureService
{
    public function __construct(
        protected TempleScriptureRepositoryInterface $repository
    ) {}

    /** @return TempleScriptureEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleScriptureDTO $dto): TempleScriptureEntity
    {
        return DB::transaction(function () use ($dto) {
            $id = ! empty($dto->id) ? $dto->id : '';
            $slug = ! empty($dto->slug) ? Str::slug($dto->slug) : null;

            $entity = TempleScriptureEntity::create(
                category_id: $dto->category_id,
                title: $dto->title,
                slug: $slug,
                author: $dto->author,
                translator: $dto->translator,
                summary: $dto->summary,
                content: $dto->content,
                pdf_url: $dto->pdf_url,
                pdf_file_size: $dto->pdf_file_size,
                pdf_page_count: $dto->pdf_page_count,
                epub_url: $dto->epub_url,
                cover_image: $dto->cover_image,
                is_featured: $dto->is_featured,
                is_public: $dto->is_public,
                is_downloaded: $dto->is_downloaded ?? true,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                category_name: $dto->category_name
            );

            $created = $this->repository->create($entity);

            if ($dto->cover_image && str_contains($dto->cover_image, 'temp')) {
                ProcessTempleScriptureImage::dispatchSync(
                    tempPath: $dto->cover_image,
                    templeScriptureId: $created->getId()
                );
            }

            if ($dto->pdf_url && str_contains($dto->pdf_url, 'temp')) {
                ProcessTempleScriptureFile::dispatchSync(
                    tempPath: $dto->pdf_url,
                    templeScriptureId: $created->getId(),
                    fileType: 'pdf'
                );
            }

            if ($dto->epub_url && str_contains($dto->epub_url, 'temp')) {
                ProcessTempleScriptureFile::dispatchSync(
                    tempPath: $dto->epub_url,
                    templeScriptureId: $created->getId(),
                    fileType: 'epub'
                );
            }

            return $created;
        });
    }

    public function findById(int $id): TempleScriptureEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleScriptureDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingEntity = $this->repository->findById($dto->id);

            if (! $existingEntity) {
                throw new NotFoundException('Not found temple scripture by '.$dto->id);
            }

            if (! empty($dto->slug)) {
                $slug = Str::slug($dto->slug);
            } else {
                $modelInstance = TempleScriptureModel::where('id', $dto->id)->first();
                if ($modelInstance) {
                    $slug = generate_unique_slug($modelInstance, $dto->title);
                } else {
                    $slug = Str::slug($dto->title);
                }
            }

            if (! $this->hasChanges($existingEntity, $dto, $slug)) {
                return new UpdateResult($existingEntity, false);
            }

            $oldCover = $existingEntity->getCoverImage();
            $oldPdf = $existingEntity->getPdfUrl();
            $oldEpub = $existingEntity->getEpubUrl();

            $newCover = $oldCover;
            if ($dto->cover_image && str_contains($dto->cover_image, 'temp')) {
                $newCover = $oldCover;
            } elseif ($dto->cover_image === '') {
                $newCover = null;
                $this->deleteFileIfExisted($oldCover);
            }

            $newPdf = $oldPdf;
            $newPdfSize = $existingEntity->getPdfFileSize();
            if ($dto->pdf_url && str_contains($dto->pdf_url, 'temp')) {
                $newPdf = $oldPdf;
                $newPdfSize = $dto->pdf_file_size ?? $existingEntity->getPdfFileSize();
            } elseif ($dto->pdf_url === '') {
                $newPdf = null;
                $newPdfSize = null;
                $this->deleteFileIfExisted($oldPdf);
            }

            $newEpub = $oldEpub;
            if ($dto->epub_url && str_contains($dto->epub_url, 'temp')) {
                $newEpub = $oldEpub;
            } elseif ($dto->epub_url === '') {
                $newEpub = null;
                $this->deleteFileIfExisted($oldEpub);
            }

            $entity = TempleScriptureEntity::update(
                id: $existingEntity->getId(),
                category_id: $dto->category_id,
                title: $dto->title,
                slug: $slug,
                author: $dto->author,
                translator: $dto->translator,
                summary: $dto->summary,
                content: $dto->content,
                pdf_url: $newPdf,
                pdf_file_size: $newPdfSize,
                pdf_page_count: $dto->pdf_page_count ?? $existingEntity->getPdfPageCount(),
                epub_url: $newEpub,
                cover_image: $newCover,
                is_featured: $dto->is_featured,
                is_public: $dto->is_public,
                is_downloaded: $dto->is_downloaded ?? $existingEntity->getIsDownloaded(),
                version: $dto->version,
                updated_by: $dto->updated_by,
                category_name: $dto->category_name ?? $existingEntity->getCategoryName()
            );

            $updated = $this->repository->update($entity);

            if ($dto->cover_image && str_contains($dto->cover_image, 'temp')) {
                ProcessTempleScriptureImage::dispatchSync(
                    tempPath: $dto->cover_image,
                    templeScriptureId: $updated->getId(),
                    oldPath: $oldCover
                );
            }

            if ($dto->pdf_url && str_contains($dto->pdf_url, 'temp')) {
                ProcessTempleScriptureFile::dispatchSync(
                    tempPath: $dto->pdf_url,
                    templeScriptureId: $updated->getId(),
                    fileType: 'pdf',
                    oldPath: $oldPdf
                );
            }

            if ($dto->epub_url && str_contains($dto->epub_url, 'temp')) {
                ProcessTempleScriptureFile::dispatchSync(
                    tempPath: $dto->epub_url,
                    templeScriptureId: $updated->getId(),
                    fileType: 'epub',
                    oldPath: $oldEpub
                );
            }

            return new UpdateResult($updated, true);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }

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
        return $entity->getCategoryId() !== $dto->category_id
            || trim($entity->getTitle()) !== trim($dto->title)
            || trim((string) $entity->getSlug()) !== trim((string) $slug)
            || trim((string) $entity->getAuthor()) !== trim((string) $dto->author)
            || trim((string) $entity->getTranslator()) !== trim((string) $dto->translator)
            || trim((string) $entity->getSummary()) !== trim((string) $dto->summary)
            || trim((string) $entity->getContent()) !== trim((string) $dto->content)
            || ($dto->pdf_url === '' && $entity->getPdfUrl() !== null)
            || ($dto->pdf_url !== null && $dto->pdf_url !== '' && $entity->getPdfUrl() !== $dto->pdf_url)
            || ($dto->epub_url === '' && $entity->getEpubUrl() !== null)
            || ($dto->epub_url !== null && $dto->epub_url !== '' && $entity->getEpubUrl() !== $dto->epub_url)
            || ($dto->cover_image === '' && $entity->getCoverImage() !== null)
            || ($dto->cover_image !== null && $dto->cover_image !== '' && $entity->getCoverImage() !== $dto->cover_image)
            || $entity->getIsFeatured() !== $dto->is_featured
            || $entity->getIsPublic() !== $dto->is_public
            || ($dto->is_downloaded !== null && $entity->getIsDownloaded() !== $dto->is_downloaded);
    }
}
