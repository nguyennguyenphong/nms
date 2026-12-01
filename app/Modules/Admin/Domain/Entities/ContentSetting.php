<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class ContentSetting
{
    private ?int $id;

    private ?string $code;

    private ?string $content_type;

    private ?int $content_id;

    private ?string $status;

    private ?int $sort_order;

    private ?int $is_featured;

    private ?int $is_public;

    private ?int $is_breaking;

    private ?int $is_repeated;

    private ?int $allow_comment;

    private ?int $allow_share;

    private ?int $allow_download;

    private ?int $allow_print;

    private ?string $notification_method;

    private ?string $meta_title;

    private ?string $slug;

    private ?string $meta_description;

    private ?string $meta_keywords;

    private ?string $og_image;

    private ?string $canonical_url;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
        ?string $content_type,
        ?int $content_id,
        ?string $status,
        ?int $sort_order,
        ?int $is_featured,
        ?int $is_public,
        ?int $is_breaking,
        ?int $is_repeated,
        ?int $allow_comment,
        ?int $allow_share,
        ?int $allow_download,
        ?int $allow_print,
        ?string $notification_method,
        ?string $meta_title,
        ?string $slug,
        ?string $meta_description,
        ?string $meta_keywords,
        ?string $og_image,
        ?string $canonical_url,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->content_type = $content_type;
        $this->content_id = $content_id;
        $this->status = $status;
        $this->sort_order = $sort_order;
        $this->is_featured = $is_featured;
        $this->is_public = $is_public;
        $this->is_breaking = $is_breaking;
        $this->is_repeated = $is_repeated;
        $this->allow_comment = $allow_comment;
        $this->allow_share = $allow_share;
        $this->allow_download = $allow_download;
        $this->allow_print = $allow_print;
        $this->notification_method = $notification_method;
        $this->meta_title = $meta_title;
        $this->slug = $slug;
        $this->meta_description = $meta_description;
        $this->meta_keywords = $meta_keywords;
        $this->og_image = $og_image;
        $this->canonical_url = $canonical_url;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
        ?string $content_type,
        ?int $content_id,
        ?string $status,
        ?int $sort_order,
        ?int $is_featured,
        ?int $is_public,
        ?int $is_breaking,
        ?int $is_repeated,
        ?int $allow_comment,
        ?int $allow_share,
        ?int $allow_download,
        ?int $allow_print,
        ?string $notification_method,
        ?string $meta_title,
        ?string $slug,
        ?string $meta_description,
        ?string $meta_keywords,
        ?string $og_image,
        ?string $canonical_url,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            $code,
            0,
            $content_type,
            $content_id,
            $status,
            $sort_order,
            $is_featured,
            $is_public,
            $is_breaking,
            $is_repeated,
            $allow_comment,
            $allow_share,
            $allow_download,
            $allow_print,
            $notification_method,
            $meta_title,
            $slug,
            $meta_description,
            $meta_keywords,
            $og_image,
            $canonical_url,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
        ?string $content_type,
        ?int $content_id,
        ?string $status,
        ?int $sort_order,
        ?int $is_featured,
        ?int $is_public,
        ?int $is_breaking,
        ?int $is_repeated,
        ?int $allow_comment,
        ?int $allow_share,
        ?int $allow_download,
        ?int $allow_print,
        ?string $notification_method,
        ?string $meta_title,
        ?string $slug,
        ?string $meta_description,
        ?string $meta_keywords,
        ?string $og_image,
        ?string $canonical_url,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $content_type,
            $content_id,
            $status,
            $sort_order,
            $is_featured,
            $is_public,
            $is_breaking,
            $is_repeated,
            $allow_comment,
            $allow_share,
            $allow_download,
            $allow_print,
            $notification_method,
            $meta_title,
            $slug,
            $meta_description,
            $meta_keywords,
            $og_image,
            $canonical_url,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getContentType(): ?string
    {
        return $this->content_type;
    }

    public function getContentId(): ?int
    {
        return $this->content_id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getSortOrder(): ?int
    {
        return $this->sort_order;
    }

    public function getIsFeatured(): ?int
    {
        return $this->is_featured;
    }

    public function getIsPublic(): ?int
    {
        return $this->is_public;
    }

    public function getIsBreaking(): ?int
    {
        return $this->is_breaking;
    }

    public function getIsRepeated(): ?int
    {
        return $this->is_repeated;
    }

    public function getAllowComment(): ?int
    {
        return $this->allow_comment;
    }

    public function getAllowShare(): ?int
    {
        return $this->allow_share;
    }

    public function getAllowDownload(): ?int
    {
        return $this->allow_download;
    }

    public function getAllowPrint(): ?int
    {
        return $this->allow_print;
    }

    public function getNotificationMethod(): ?string
    {
        return $this->notification_method;
    }

    public function getMetaTitle(): ?string
    {
        return $this->meta_title;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getMetaDescription(): ?string
    {
        return $this->meta_description;
    }

    public function getMetaKeyWords(): ?string
    {
        return $this->meta_keywords;
    }

    public function getOgImage(): ?string
    {
        return $this->og_image;
    }

    public function getCanonicalUrl(): ?string
    {
        return $this->canonical_url;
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

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}
