<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple scripture.
 */
class TempleScripture extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private int $categoryId;

    private string $title;

    private string $slug;

    private ?string $author;

    private ?string $translator;

    private string $summary;

    private ?string $content;

    private ?string $pdfUrl;

    private ?int $pdfFileSize;

    private ?int $pdfPageCount;

    private ?string $epubUrl;

    private ?string $coverImage;

    private int $downloadCount;

    private int $viewCount;

    private bool $isFeatured;

    private bool $isPublic;

    private bool $isDownloaded;

    private ?string $createdName;

    private ?string $updatedName;

    private ?string $categoryName;

    public function __construct(
        int $id,
        int $category_id,
        string $title,
        string $slug,
        ?string $author,
        ?string $translator,
        string $summary,
        ?string $content,
        ?string $pdf_url,
        ?int $pdf_file_size,
        ?int $pdf_page_count,
        ?string $epub_url,
        ?string $cover_image,
        int $download_count,
        int $view_count,
        bool $is_featured,
        bool $is_public,
        bool $is_downloaded,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $category_name = null,
    ) {
        $this->id = $id;
        $this->categoryId = $category_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->author = $author;
        $this->translator = $translator;
        $this->summary = $summary;
        $this->content = $content;
        $this->pdfUrl = $pdf_url;
        $this->pdfFileSize = $pdf_file_size;
        $this->pdfPageCount = $pdf_page_count;
        $this->epubUrl = $epub_url;
        $this->coverImage = $cover_image;
        $this->downloadCount = $download_count;
        $this->viewCount = $view_count;
        $this->isFeatured = $is_featured;
        $this->isPublic = $is_public;
        $this->isDownloaded = $is_downloaded;
        $this->version = $version;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
        $this->categoryName = $category_name;
    }

    private static function validateBusinessLogic(string $title, string $summary): void
    {
        if (mb_strlen(trim($title)) < 5) {
            throw new BusinessException(trans('admin.validation.min5', ['min' => 5]));
        }

        if (mb_strlen(trim($summary)) < 5) {
            throw new BusinessException(trans('admin.validation.min5', ['min' => 5]));
        }
    }

    public static function create(
        int $category_id,
        string $title,
        ?string $slug,
        ?string $author,
        ?string $translator,
        string $summary,
        ?string $content,
        ?string $pdf_url,
        ?int $pdf_file_size,
        ?int $pdf_page_count,
        ?string $epub_url,
        ?string $cover_image,
        bool $is_featured,
        bool $is_public,
        bool $is_downloaded,
        ?int $created_by,
        ?int $updated_by,
        ?string $category_name = null
    ): self {
        self::validateBusinessLogic($title, $summary);

        return new self(
            id: 0,
            category_id: $category_id,
            title: $title,
            slug: (string) $slug,
            author: $author,
            translator: $translator,
            summary: $summary,
            content: $content,
            pdf_url: $pdf_url,
            pdf_file_size: $pdf_file_size,
            pdf_page_count: $pdf_page_count,
            epub_url: $epub_url,
            cover_image: $cover_image,
            download_count: 0,
            view_count: 0,
            is_featured: $is_featured,
            is_public: $is_public,
            is_downloaded: $is_downloaded,
            version: 1,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
            category_name: $category_name,
        );
    }

    public static function update(
        int $id,
        int $category_id,
        string $title,
        ?string $slug,
        ?string $author,
        ?string $translator,
        string $summary,
        ?string $content,
        ?string $pdf_url,
        ?int $pdf_file_size,
        ?int $pdf_page_count,
        ?string $epub_url,
        ?string $cover_image,
        bool $is_featured,
        bool $is_public,
        bool $is_downloaded,
        int $version,
        ?int $updated_by,
        ?string $category_name = null
    ): self {
        self::validateBusinessLogic($title, $summary);

        return new self(
            id: $id,
            category_id: $category_id,
            title: $title,
            slug: (string) $slug,
            author: $author,
            translator: $translator,
            summary: $summary,
            content: $content,
            pdf_url: $pdf_url,
            pdf_file_size: $pdf_file_size,
            pdf_page_count: $pdf_page_count,
            epub_url: $epub_url,
            cover_image: $cover_image,
            download_count: 0,
            view_count: 0,
            is_featured: $is_featured,
            is_public: $is_public,
            is_downloaded: $is_downloaded,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
            category_name: $category_name,
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            category_id: (int) ($attributes['category_id'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            author: self::normalizeNullableString($attributes['author'] ?? null),
            translator: self::normalizeNullableString($attributes['translator'] ?? null),
            summary: (string) ($attributes['summary'] ?? ''),
            content: isset($attributes['content']) ? (string) $attributes['content'] : null,
            pdf_url: self::normalizeNullableString($attributes['pdf_url'] ?? null),
            pdf_file_size: self::parseNullableInt($attributes['pdf_file_size'] ?? null),
            pdf_page_count: self::parseNullableInt($attributes['pdf_page_count'] ?? null),
            epub_url: self::normalizeNullableString($attributes['epub_url'] ?? null),
            cover_image: self::normalizeNullableString($attributes['cover_image'] ?? null),
            download_count: (int) ($attributes['download_count'] ?? 0),
            view_count: (int) ($attributes['view_count'] ?? 0),
            is_featured: (bool) ($attributes['is_featured'] ?? false),
            is_public: (bool) ($attributes['is_public'] ?? true),
            is_downloaded: (bool) ($attributes['is_downloaded'] ?? false),
            version: (int) ($attributes['version'] ?? 1),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            category_name: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
        );
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function getTranslator(): ?string
    {
        return $this->translator;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getPdfUrl(): ?string
    {
        return $this->pdfUrl;
    }

    public function getPdfFileSize(): ?int
    {
        return $this->pdfFileSize;
    }

    public function getPdfPageCount(): ?int
    {
        return $this->pdfPageCount;
    }

    public function getEpubUrl(): ?string
    {
        return $this->epubUrl;
    }

    public function getCoverImage(): ?string
    {
        return $this->coverImage;
    }

    public function getDownloadCount(): int
    {
        return $this->downloadCount;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function getIsFeatured(): bool
    {
        return $this->isFeatured;
    }

    public function getIsPublic(): bool
    {
        return $this->isPublic;
    }

    public function getIsDownloaded(): bool
    {
        return $this->isDownloaded;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }

    public function getCategoryName(): ?string
    {
        return $this->categoryName;
    }
}
