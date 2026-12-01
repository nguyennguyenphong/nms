<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class DharmaVoice
{
    private ?int $id;


    private int $category_id;

    private ?int $monastic_id;

    private string $title;

    private ?string $slug;

    private ?string $description;

    private ?string $content;

    private string $type;

    private ?string $media_url;

    private ?int $duration;

    private int $view_count;

    private int $is_featured;

    private string $status;

    private ?string $thumbnail;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;


    private ?string $updated_name;


    private ?string $category_name;


    private ?string $monastic_name;

    public function __construct(
        ?int $id,
        int $category_id,
        ?int $monastic_id,
        string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        string $type,
        ?int $duration,
        int $view_count,
        int $is_featured,
        string $status,
        ?string $thumbnail,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $category_name = null,
        ?string $monastic_name = null,
        ?string $media_url = null
    ) {
        $this->id = $id;
        $this->category_id = $category_id;
        $this->monastic_id = $monastic_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->type = $type;
        $this->media_url = $media_url;
        $this->duration = $duration;
        $this->view_count = $view_count;
        $this->is_featured = $is_featured;
        $this->status = $status;
        $this->thumbnail = $thumbnail;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->category_name = $category_name;
        $this->monastic_name = $monastic_name;
    }

    private static function validateBusinessLogic(string $title, ?string $media_url = null): void
    {
        if (empty(trim($title))) {
            throw new BusinessException('Tiêu đề pháp âm không được để trống');
        }
    }

    public static function create(
        int $category_id,
        ?int $monastic_id,
        string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        string $type,
        ?int $duration,
        int $is_featured,
        string $status,
        ?string $thumbnail,
        ?int $created_by,
        ?int $updated_by,
        ?string $media_url = null,
        int $version = 1,
        ?string $monastic_name = null
    ): self {
        self::validateBusinessLogic($title, $media_url);

        return new self(
            id: null,
            category_id: $category_id,
            monastic_id: $monastic_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            type: $type,
            media_url: $media_url,
            duration: $duration,
            view_count: 0,
            is_featured: $is_featured,
            status: $status,
            thumbnail: $thumbnail,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
            category_name: null,
            monastic_name: $monastic_name
        );
    }

    public static function update(
        ?int $id,
        int $category_id,
        ?int $monastic_id,
        string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        string $type,
        ?int $duration,
        int $is_featured,
        string $status,
        ?string $thumbnail,
        ?int $updated_by,
        ?string $media_url = null,
        int $version = 1,
        ?string $monastic_name = null
    ): self {
        self::validateBusinessLogic($title, $media_url);

        return new self(
            id: $id,
            category_id: $category_id,
            monastic_id: $monastic_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            type: $type,
            media_url: $media_url,
            duration: $duration,
            view_count: 0,
            is_featured: $is_featured,
            status: $status,
            thumbnail: $thumbnail,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
            category_name: null,
            monastic_name: $monastic_name
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    public function getMonasticId(): ?int
    {
        return $this->monastic_id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getMediaUrl(): ?string
    {
        return $this->media_url;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function getViewCount(): int
    {
        return $this->view_count;
    }

    public function getIsFeatured(): int
    {
        return $this->is_featured;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getVersion(): int
    {
        return $this->version;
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

    public function getMonasticName(): ?string
    {
        return $this->monastic_name;
    }
}
