<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Retreat
{
    private ?int $id;

    private ?string $code;

    private ?int $retreat_category_id;

    private ?string $retreat_name;

    private ?string $slug;

    private ?string $description;

    private ?string $content;

    private ?Carbon $start_time;

    private ?Carbon $end_time;

    private ?int $max_participants;

    private ?int $current_participants;

    private ?int $fee_amount;

    private ?string $status;

    private ?string $thumbnail;

    private ?string $banner;

    private ?string $avatar;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    private int $version;

    private ?string $category_name;

    private ?string $category_code;

    public function __construct(
        ?int $id,
        ?string $code,
        ?int $retreat_category_id,
        ?string $retreat_name,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?Carbon $start_time,
        ?Carbon $end_time,
        ?int $max_participants,
        ?int $current_participants,
        ?int $fee_amount,
        ?string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null,
        int $version = 1,
        ?string $category_name = null,
        ?string $category_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->retreat_category_id = $retreat_category_id;
        $this->retreat_name = $retreat_name;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->max_participants = $max_participants;
        $this->current_participants = $current_participants;
        $this->fee_amount = $fee_amount;
        $this->status = $status;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->avatar = $avatar;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
        $this->version = $version;
        $this->category_name = $category_name;
        $this->category_code = $category_code;
    }

    public static function create(
        ?string $code,
        ?int $retreat_category_id,
        ?string $retreat_name,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?Carbon $start_time,
        ?Carbon $end_time,
        ?int $max_participants,
        ?int $current_participants,
        ?int $fee_amount,
        ?string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $retreat_category_id,
            $retreat_name,
            $slug,
            $description,
            $content,
            $start_time,
            $end_time,
            $max_participants,
            $current_participants,
            $fee_amount,
            $status,
            $thumbnail,
            $banner,
            $avatar,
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
        ?int $retreat_category_id,
        ?string $retreat_name,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?Carbon $start_time,
        ?Carbon $end_time,
        ?int $max_participants,
        ?int $current_participants,
        ?int $fee_amount,
        ?string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?int $updated_by,
        int $version = 1
    ): self {
        return new self(
            $id,
            $code,
            $retreat_category_id,
            $retreat_name,
            $slug,
            $description,
            $content,
            $start_time,
            $end_time,
            $max_participants,
            $current_participants,
            $fee_amount,
            $status,
            $thumbnail,
            $banner,
            $avatar,
            null,
            null,
            null,
            null,
            $updated_by,
            null,
            null,
            null,
            null,
            $version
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

    public function getRetreatCategoryId(): ?int
    {
        return $this->retreat_category_id;
    }

    public function getRetreatName(): ?string
    {
        return $this->retreat_name;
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

    public function getStartTime(): ?Carbon
    {
        return $this->start_time;
    }

    public function getEndTime(): ?Carbon
    {
        return $this->end_time;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->max_participants;
    }

    public function getCurrentParticipants(): ?int
    {
        return $this->current_participants;
    }

    public function getFeeAmount(): ?int
    {
        return $this->fee_amount;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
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

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }

    public function getCategoryCode(): ?string
    {
        return $this->category_code;
    }
}
