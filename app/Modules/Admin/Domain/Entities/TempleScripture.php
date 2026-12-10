<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class TempleScripture
{
    private int $id;

    private int $category_id;

    private string $title;

    private string $slug;

    private ?string $author;

    private ?string $translator;

    private string $summary;

    private ?string $content;

    private ?string $pdf_url;

    private ?int $pdf_file_size;

    private ?int $pdf_page_count;

    private ?string $epub_url;

    private ?string $cover_image;

    private int $download_count;

    private int $view_count;

    private bool $is_featured;

    private bool $is_public;

    private bool $is_downloaded;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $category_name;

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
        $this->category_id = $category_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->author = $author;
        $this->translator = $translator;
        $this->summary = $summary;
        $this->content = $content;
        $this->pdf_url = $pdf_url;
        $this->pdf_file_size = $pdf_file_size;
        $this->pdf_page_count = $pdf_page_count;
        $this->epub_url = $epub_url;
        $this->cover_image = $cover_image;
        $this->download_count = $download_count;
        $this->view_count = $view_count;
        $this->is_featured = $is_featured;
        $this->is_public = $is_public;
        $this->is_downloaded = $is_downloaded;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->category_name = $category_name;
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

    public function getId(): int
    {
        return $this->id;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getCategoryId(): int
    {
        return $this->category_id;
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
        return $this->pdf_url;
    }

    public function getPdfFileSize(): ?int
    {
        return $this->pdf_file_size;
    }

    public function getPdfPageCount(): ?int
    {
        return $this->pdf_page_count;
    }

    public function getEpubUrl(): ?string
    {
        return $this->epub_url;
    }

    public function getCoverImage(): ?string
    {
        return $this->cover_image;
    }

    public function getDownloadCount(): int
    {
        return $this->download_count;
    }

    public function getViewCount(): int
    {
        return $this->view_count;
    }

    public function getIsFeatured(): bool
    {
        return $this->is_featured;
    }

    public function getIsPublic(): bool
    {
        return $this->is_public;
    }

    public function getIsDownloaded(): bool
    {
        return $this->is_downloaded;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }
}
