<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class TempleScripture
{
    private int $id;

    private string $code;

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

    private int $is_featured;

    private int $is_public;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $created_code;

    private ?string $updated_code;

    private ?string $category_name;

    private ?string $category_code;

    public function __construct(
        int $id,
        string $code,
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
        int $is_featured,
        int $is_public,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $category_name = null,
        ?string $category_code = null,
        ?string $created_code = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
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
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->category_name = $category_name;
        $this->category_code = $category_code;
        $this->created_code = $created_code;
        $this->updated_code = $updated_code;
    }

    private static function validateBusinessLogic(string $title): void
    {
        if (strlen(trim($title)) < 2) {
            throw new BusinessException('Tiêu đề kinh sách quá ngắn (tối thiểu 2 ký tự)');
        }
    }

    public static function create(
        string $code,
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
        int $is_featured,
        int $is_public,
        ?int $created_by,
        ?int $updated_by,
        ?string $category_name = null
    ): self {
        self::validateBusinessLogic($title);

        return new self(
            id: 0,
            code: $code,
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
            version: 1,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
            category_name: $category_name,
            category_code: null
        );
    }

    public static function update(
        int $id,
        string $code,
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
        int $is_featured,
        int $is_public,
        int $version,
        ?int $updated_by,
        ?string $category_name = null
    ): self {
        self::validateBusinessLogic($title);

        return new self(
            id: $id,
            code: $code,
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
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
            category_name: $category_name,
            category_code: null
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

    public function getCode(): string
    {
        return $this->code;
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

    public function getIsFeatured(): int
    {
        return $this->is_featured;
    }

    public function getIsPublic(): int
    {
        return $this->is_public;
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

    public function getCategoryCode(): ?string
    {
        return $this->category_code;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}
