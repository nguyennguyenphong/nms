<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple retreat.
 */
class Retreat extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private int $retreatCategoryId;

    private string $retreatName;

    private string $slug;

    private ?string $description;

    private string $content;

    private Carbon $startTime;

    private Carbon $endTime;

    private ?int $maxParticipants;

    private int $currentParticipants;

    private float $feeAmount;

    private string $status;

    private ?string $thumbnail;

    private ?string $banner;

    private ?string $avatar;

    private ?string $createdName;

    private ?string $updatedName;

    private ?string $categoryName;

    public function __construct(
        int $id,
        int $retreat_category_id,
        string $retreat_name,
        string $slug,
        ?string $description,
        string $content,
        Carbon $start_time,
        Carbon $end_time,
        ?int $max_participants,
        int $current_participants,
        float $fee_amount,
        string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
        int $version = 1,
        ?string $category_name = null,
    ) {
        $this->id = $id;
        $this->retreatCategoryId = $retreat_category_id;
        $this->retreatName = $retreat_name;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->startTime = $start_time;
        $this->endTime = $end_time;
        $this->maxParticipants = $max_participants;
        $this->currentParticipants = $current_participants;
        $this->feeAmount = $fee_amount;
        $this->status = $status;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->avatar = $avatar;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
        $this->version = $version;
        $this->categoryName = $category_name;
    }

    public static function create(
        ?int $retreat_category_id,
        ?string $retreat_name,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?Carbon $start_time,
        ?Carbon $end_time,
        ?int $max_participants,
        ?int $current_participants,
        ?float $fee_amount,
        ?string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (int) ($retreat_category_id ?? 0),
            (string) ($retreat_name ?? ''),
            (string) ($slug ?? ''),
            $description,
            (string) ($content ?? ''),
            $start_time ?? Carbon::now(),
            $end_time ?? Carbon::now(),
            $max_participants,
            (int) ($current_participants ?? 0),
            (float) ($fee_amount ?? 0.0),
            (string) ($status ?? ''),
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
        int $id,
        ?int $retreat_category_id,
        ?string $retreat_name,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?Carbon $start_time,
        ?Carbon $end_time,
        ?int $max_participants,
        ?int $current_participants,
        ?float $fee_amount,
        ?string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?int $updated_by,
        int $version = 1
    ): self {
        return new self(
            $id,
            (int) ($retreat_category_id ?? 0),
            (string) ($retreat_name ?? ''),
            (string) ($slug ?? ''),
            $description,
            (string) ($content ?? ''),
            $start_time ?? Carbon::now(),
            $end_time ?? Carbon::now(),
            $max_participants,
            (int) ($current_participants ?? 0),
            (float) ($fee_amount ?? 0.0),
            (string) ($status ?? ''),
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
            $version,
            null
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            retreat_category_id: (int) ($attributes['retreat_category_id'] ?? 0),
            retreat_name: (string) ($attributes['retreat_name'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            content: (string) ($attributes['content'] ?? ''),
            start_time: self::parseNullableCarbon($attributes['start_time'] ?? null) ?? Carbon::now(),
            end_time: self::parseNullableCarbon($attributes['end_time'] ?? null) ?? Carbon::now(),
            max_participants: self::parseNullableInt($attributes['max_participants'] ?? null),
            current_participants: (int) ($attributes['current_participants'] ?? 0),
            fee_amount: (float) ($attributes['fee_amount'] ?? 0.0),
            status: (string) ($attributes['status'] ?? ''),
            thumbnail: isset($attributes['thumbnail']) ? (string) $attributes['thumbnail'] : null,
            banner: isset($attributes['banner']) ? (string) $attributes['banner'] : null,
            avatar: isset($attributes['avatar']) ? (string) $attributes['avatar'] : null,
            deleted_at: $audit->getDeletedAt(),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            version: (int) ($attributes['version'] ?? 1),
            category_name: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
        );
    }

    public function getRetreatCategoryId(): int
    {
        return $this->retreatCategoryId;
    }

    public function getRetreatName(): string
    {
        return $this->retreatName;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getStartTime(): Carbon
    {
        return $this->startTime;
    }

    public function getEndTime(): Carbon
    {
        return $this->endTime;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->maxParticipants;
    }

    public function getCurrentParticipants(): int
    {
        return $this->currentParticipants;
    }

    public function getFeeAmount(): float
    {
        return $this->feeAmount;
    }

    public function getStatus(): string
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
