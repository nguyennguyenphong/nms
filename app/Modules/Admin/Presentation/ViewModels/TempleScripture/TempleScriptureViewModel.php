<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleScripture;

use Carbon\CarbonInterface;
use JsonSerializable;

class TempleScriptureViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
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
        public readonly int $is_featured,
        public readonly int $is_public,
        public readonly int $version,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $category_name,
        public readonly ?string $category_code,
        public readonly ?string $created_code = null,
        public readonly ?string $updated_code = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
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
            version: $entity->getVersion(),
            deleted_at: $entity->getDeletedAt() instanceof CarbonInterface ? $entity->getDeletedAt()->toDateTimeString() : (is_string($entity->getDeletedAt()) ? $entity->getDeletedAt() : null),
            created_at: $entity->getCreatedAt() instanceof CarbonInterface ? $entity->getCreatedAt()->toDateTimeString() : (is_string($entity->getCreatedAt()) ? $entity->getCreatedAt() : null),
            updated_at: $entity->getUpdatedAt() instanceof CarbonInterface ? $entity->getUpdatedAt()->toDateTimeString() : (is_string($entity->getUpdatedAt()) ? $entity->getUpdatedAt() : null),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            category_name: $entity->getCategoryName(),
            category_code: $entity->getCategoryCode(),
            created_code: $entity->getCreatedCode(),
            updated_code: $entity->getUpdatedCode()
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'category_id' => $this->category_id,
            'category_name' => $this->category_name,
            'category_code' => $this->category_code,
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
            'is_featured_badge' => $this->is_featured === 1 ? 'primary' : 'secondary',
            'is_public' => $this->is_public,
            'is_public_label' => $this->is_public === 1 ? 'Công khai' : 'Ẩn',
            'is_public_badge' => $this->is_public === 1 ? 'success' : 'danger',
            'version' => $this->version,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_code' => $this->created_code,
            'updated_code' => $this->updated_code,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'detail_url' => $this->code ? route('admin.temple-scripture.detail', $this->code) : null,
            'delete_url' => $this->code ? route('admin.temple-scripture.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
