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
        int $categoryId,
        string $title,
        string $slug,
        ?string $author,
        ?string $translator,
        string $summary,
        ?string $content,
        ?string $pdfUrl,
        ?int $pdfFileSize,
        ?int $pdfPageCount,
        ?string $epubUrl,
        ?string $coverImage,
        int $downloadCount,
        int $viewCount,
        bool $isFeatured,
        bool $isPublic,
        bool $isDownloaded,
        int $version = 1,
        ?Carbon $deletedAt = null,
        ?Carbon $createdAt = null,
        ?Carbon $updatedAt = null,
        ?int $createdBy = null,
        ?int $updatedBy = null,
        ?string $createdName = null,
        ?string $updatedName = null,
        ?string $categoryName = null,
    ) {
        $this->id = $id;
        $this->categoryId = $categoryId;
        $this->title = $title;
        $this->slug = $slug;
        $this->author = $author;
        $this->translator = $translator;
        $this->summary = $summary;
        $this->content = $content;
        $this->pdfUrl = $pdfUrl;
        $this->pdfFileSize = $pdfFileSize;
        $this->pdfPageCount = $pdfPageCount;
        $this->epubUrl = $epubUrl;
        $this->coverImage = $coverImage;
        $this->downloadCount = $downloadCount;
        $this->viewCount = $viewCount;
        $this->isFeatured = $isFeatured;
        $this->isPublic = $isPublic;
        $this->isDownloaded = $isDownloaded;
        $this->version = $version;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
        $this->categoryName = $categoryName;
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
        int $categoryId,
        string $title,
        ?string $slug,
        ?string $author,
        ?string $translator,
        string $summary,
        ?string $content,
        ?string $pdfUrl,
        ?int $pdfFileSize,
        ?int $pdfPageCount,
        ?string $epubUrl,
        ?string $coverImage,
        bool $isFeatured,
        bool $isPublic,
        bool $isDownloaded,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $categoryName = null
    ): self {
        self::validateBusinessLogic($title, $summary);

        return new self(
            id: 0,
            categoryId: $categoryId,
            title: $title,
            slug: (string) $slug,
            author: $author,
            translator: $translator,
            summary: $summary,
            content: $content,
            pdfUrl: $pdfUrl,
            pdfFileSize: $pdfFileSize,
            pdfPageCount: $pdfPageCount,
            epubUrl: $epubUrl,
            coverImage: $coverImage,
            downloadCount: 0,
            viewCount: 0,
            isFeatured: $isFeatured,
            isPublic: $isPublic,
            isDownloaded: $isDownloaded,
            version: 1,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            createdName: null,
            updatedName: null,
            categoryName: $categoryName,
        );
    }

    public static function update(
        int $id,
        int $categoryId,
        string $title,
        ?string $slug,
        ?string $author,
        ?string $translator,
        string $summary,
        ?string $content,
        ?string $pdfUrl,
        ?int $pdfFileSize,
        ?int $pdfPageCount,
        ?string $epubUrl,
        ?string $coverImage,
        bool $isFeatured,
        bool $isPublic,
        bool $isDownloaded,
        int $version,
        ?int $updatedBy,
        ?string $categoryName = null
    ): self {
        self::validateBusinessLogic($title, $summary);

        return new self(
            id: $id,
            categoryId: $categoryId,
            title: $title,
            slug: (string) $slug,
            author: $author,
            translator: $translator,
            summary: $summary,
            content: $content,
            pdfUrl: $pdfUrl,
            pdfFileSize: $pdfFileSize,
            pdfPageCount: $pdfPageCount,
            epubUrl: $epubUrl,
            coverImage: $coverImage,
            downloadCount: 0,
            viewCount: 0,
            isFeatured: $isFeatured,
            isPublic: $isPublic,
            isDownloaded: $isDownloaded,
            version: $version,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy,
            createdName: null,
            updatedName: null,
            categoryName: $categoryName,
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
            categoryId: (int) ($attributes['category_id'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            author: self::normalizeNullableString($attributes['author'] ?? null),
            translator: self::normalizeNullableString($attributes['translator'] ?? null),
            summary: (string) ($attributes['summary'] ?? ''),
            content: isset($attributes['content']) ? (string) $attributes['content'] : null,
            pdfUrl: self::normalizeNullableString($attributes['pdf_url'] ?? null),
            pdfFileSize: self::parseNullableInt($attributes['pdf_file_size'] ?? null),
            pdfPageCount: self::parseNullableInt($attributes['pdf_page_count'] ?? null),
            epubUrl: self::normalizeNullableString($attributes['epub_url'] ?? null),
            coverImage: self::normalizeNullableString($attributes['cover_image'] ?? null),
            downloadCount: (int) ($attributes['download_count'] ?? 0),
            viewCount: (int) ($attributes['view_count'] ?? 0),
            isFeatured: (bool) ($attributes['is_featured'] ?? false),
            isPublic: (bool) ($attributes['is_public'] ?? true),
            isDownloaded: (bool) ($attributes['is_downloaded'] ?? false),
            version: (int) ($attributes['version'] ?? 1),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            categoryName: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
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
