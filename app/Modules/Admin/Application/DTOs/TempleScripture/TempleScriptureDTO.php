<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleScripture;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleScripture operations. */
class TempleScriptureDTO extends BaseDTO
{
    public function __construct(
        public readonly int $categoryId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $author,
        public readonly ?string $translator,
        public readonly string $summary,
        public readonly ?string $content,
        public readonly ?string $pdfUrl,
        public readonly ?int $pdfFileSize,
        public readonly ?int $pdfPageCount,
        public readonly ?string $epubUrl,
        public readonly ?string $coverImage,
        public readonly bool $isFeatured,
        public readonly bool $isPublic,
        public readonly ?bool $isDownloaded,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?string $categoryName = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            categoryId: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            author: $data['author'] ?? null,
            translator: $data['translator'] ?? null,
            summary: (string) ($data['summary'] ?? ''),
            content: $data['content'] ?? null,
            pdfUrl: $data['pdf_url'] ?? null,
            pdfFileSize: self::parsePositiveInt($data['pdf_file_size'] ?? null),
            pdfPageCount: self::parsePositiveInt($data['pdf_page_count'] ?? null),
            epubUrl: $data['epub_url'] ?? null,
            coverImage: $data['cover_image'] ?? null,
            isFeatured: self::parseBool($data['is_featured'] ?? null, false),
            isPublic: self::parseBool($data['is_public'] ?? null, true),
            isDownloaded: isset($data['is_downloaded']) ? self::parseBool($data['is_downloaded']) : null,
            createdBy: $userId,
            updatedBy: $userId,
            categoryName: $data['category_name'] ?? null,
            id: null,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            categoryId: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            author: $data['author'] ?? null,
            translator: $data['translator'] ?? null,
            summary: (string) ($data['summary'] ?? ''),
            content: $data['content'] ?? null,
            pdfUrl: $data['pdf_url'] ?? null,
            pdfFileSize: self::parsePositiveInt($data['pdf_file_size'] ?? null),
            pdfPageCount: self::parsePositiveInt($data['pdf_page_count'] ?? null),
            epubUrl: $data['epub_url'] ?? null,
            coverImage: $data['cover_image'] ?? null,
            isFeatured: self::parseBool($data['is_featured'] ?? null, false),
            isPublic: self::parseBool($data['is_public'] ?? null, true),
            isDownloaded: isset($data['is_downloaded']) ? self::parseBool($data['is_downloaded']) : null,
            version: (int) ($data['version'] ?? 1),
            updatedBy: $userId,
            categoryName: $data['category_name'] ?? null,
            operation: 'update',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'category_id' => $this->categoryId,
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
            'is_featured' => $this->isFeatured,
            'is_public' => $this->isPublic,
            'is_downloaded' => $this->isDownloaded,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'category_name' => $this->categoryName,
        ];
    }
}
