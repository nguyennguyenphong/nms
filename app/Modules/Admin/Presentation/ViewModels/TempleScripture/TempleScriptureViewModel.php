<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleScripture;

use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use Carbon\CarbonInterface;
use JsonSerializable;

class TempleScriptureViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly int $category_id,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $author,
        public readonly ?string $translator,
        public readonly string $summary,
        public readonly ?string $content,
        public readonly ?string $pdf_url,
        public readonly ?int $pdf_file_size,
        public readonly ?int $pdf_page_count,
        public readonly ?string $epub_url,
        public readonly ?string $cover_image,
        public readonly int $download_count,
        public readonly int $view_count,
        public readonly bool $is_featured,
        public readonly bool $is_public,
        public readonly bool $is_downloaded,
        public readonly int $version,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $category_name,
    ) {}

    public static function fromEntity(TempleScriptureEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            category_id: $entity->getCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            author: $entity->getAuthor(),
            translator: $entity->getTranslator(),
            summary: $entity->getSummary(),
            content: $entity->getContent(),
            pdf_url: $entity->getPdfUrl(),
            pdf_file_size: $entity->getPdfFileSize(),
            pdf_page_count: $entity->getPdfPageCount(),
            epub_url: $entity->getEpubUrl(),
            cover_image: $entity->getCoverImage(),
            download_count: $entity->getDownloadCount(),
            view_count: $entity->getViewCount(),
            is_featured: $entity->getIsFeatured(),
            is_public: $entity->getIsPublic(),
            is_downloaded: $entity->getIsDownloaded(),
            version: $entity->getVersion(),
            deleted_at: $entity->getDeletedAt() instanceof CarbonInterface ? $entity->getDeletedAt()->toDateTimeString() : (is_string($entity->getDeletedAt()) ? $entity->getDeletedAt() : null),
            created_at: $entity->getCreatedAt() instanceof CarbonInterface ? $entity->getCreatedAt()->toDateTimeString() : (is_string($entity->getCreatedAt()) ? $entity->getCreatedAt() : null),
            updated_at: $entity->getUpdatedAt() instanceof CarbonInterface ? $entity->getUpdatedAt()->toDateTimeString() : (is_string($entity->getUpdatedAt()) ? $entity->getUpdatedAt() : null),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            category_name: $entity->getCategoryName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $createdFormatted = $this->created_at ? formatDatetime($this->created_at) : null;
        $updatedFormatted = $this->updated_at ? formatDatetime($this->updated_at) : null;

        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category_name' => $this->category_name,
            'category_url' => $this->category_id ? route('admin.temple-scripture-category.detail', $this->category_id) : null,
            'title' => $this->title,
            'slug' => $this->slug,
            'author' => $this->author,
            'translator' => $this->translator,
            'summary' => $this->summary,
            'content' => $this->content,
            'pdf_url' => $this->pdf_url,
            'pdf_file_size' => $this->pdf_file_size,
            'pdf_page_count' => $this->pdf_page_count,
            'epub_url' => $this->epub_url,
            'cover_image' => $this->cover_image,
            'download_count' => $this->download_count,
            'view_count' => $this->view_count,
            'is_featured' => $this->is_featured,
            'is_public' => $this->is_public,
            'is_downloaded' => $this->is_downloaded,
            'version' => $this->version,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name,
            'updated_name' => $this->updated_name,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'detail_url' => $this->id ? route('admin.temple-scripture.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.temple-scripture.delete', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.temple-scripture.confirmDelete', $this->id) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
