<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleScripture;

use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;
use Carbon\CarbonInterface;

class TempleScriptureViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $categoryId,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $author,
        public readonly ?string $translator,
        public readonly string $summary,
        public readonly ?string $content,
        public readonly ?string $pdfUrl,
        public readonly ?int $pdfFileSize,
        public readonly ?int $pdfPageCount,
        public readonly ?string $epubUrl,
        public readonly ?string $coverImage,
        public readonly int $downloadCount,
        public readonly int $viewCount,
        public readonly bool $isFeatured,
        public readonly bool $isPublic,
        public readonly bool $isDownloaded,
        public readonly int $version,
        public readonly ?string $deletedAt,
        public readonly ?string $createdAt,
        public readonly ?string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly ?string $categoryName,
    ) {}

    public static function fromEntity(TempleScriptureEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            categoryId: $entity->getCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            author: $entity->getAuthor(),
            translator: $entity->getTranslator(),
            summary: $entity->getSummary(),
            content: $entity->getContent(),
            pdfUrl: $entity->getPdfUrl(),
            pdfFileSize: $entity->getPdfFileSize(),
            pdfPageCount: $entity->getPdfPageCount(),
            epubUrl: $entity->getEpubUrl(),
            coverImage: $entity->getCoverImage(),
            downloadCount: $entity->getDownloadCount(),
            viewCount: $entity->getViewCount(),
            isFeatured: $entity->getIsFeatured(),
            isPublic: $entity->getIsPublic(),
            isDownloaded: $entity->getIsDownloaded(),
            version: $entity->getVersion(),
            deletedAt: $entity->getDeletedAt() instanceof CarbonInterface ? $entity->getDeletedAt()->toDateTimeString() : (is_string($entity->getDeletedAt()) ? $entity->getDeletedAt() : null),
            createdAt: $entity->getCreatedAt() instanceof CarbonInterface ? $entity->getCreatedAt()->toDateTimeString() : (is_string($entity->getCreatedAt()) ? $entity->getCreatedAt() : null),
            updatedAt: $entity->getUpdatedAt() instanceof CarbonInterface ? $entity->getUpdatedAt()->toDateTimeString() : (is_string($entity->getUpdatedAt()) ? $entity->getUpdatedAt() : null),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            categoryName: $entity->getCategoryName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $createdFormatted = self::formatNullableDatetime($this->createdAt);
        $updatedFormatted = self::formatNullableDatetime($this->updatedAt);

        return [
            'id' => $this->id,
            'category_id' => $this->categoryId,
            'category_name' => $this->categoryName,
            'category_url' => $this->categoryId ? route('admin.temple-scripture-category.detail', $this->categoryId) : null,
            'title' => $this->title,
            'slug' => $this->slug,
            'author' => $this->author,
            'translator' => $this->translator,
            'summary' => $this->summary,
            'content' => $this->content,
            'pdf_url' => $this->pdfUrl,
            'pdf_file_size' => $this->pdfFileSize,
            'pdf_page_count' => $this->pdfPageCount,
            'epub_url' => $this->epubUrl,
            'cover_image' => $this->coverImage,
            'download_count' => $this->downloadCount,
            'view_count' => $this->viewCount,
            'is_featured' => $this->isFeatured,
            'is_public' => $this->isPublic,
            'is_downloaded' => $this->isDownloaded,
            'version' => $this->version,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'detail_url' => $this->id ? route('admin.temple-scripture.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.temple-scripture.delete', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.temple-scripture.confirmDelete', $this->id) : null,
        ];
    }
}
