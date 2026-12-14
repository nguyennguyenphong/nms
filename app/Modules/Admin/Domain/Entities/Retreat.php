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
        int $retreatCategoryId,
        string $retreatName,
        string $slug,
        ?string $description,
        string $content,
        Carbon $startTime,
        Carbon $endTime,
        ?int $maxParticipants,
        int $currentParticipants,
        float $feeAmount,
        string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
        int $version = 1,
        ?string $categoryName = null,
    ) {
        $this->id = $id;
        $this->retreatCategoryId = $retreatCategoryId;
        $this->retreatName = $retreatName;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->maxParticipants = $maxParticipants;
        $this->currentParticipants = $currentParticipants;
        $this->feeAmount = $feeAmount;
        $this->status = $status;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->avatar = $avatar;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
        $this->version = $version;
        $this->categoryName = $categoryName;
    }

    public static function create(
        ?int $retreatCategoryId,
        ?string $retreatName,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?Carbon $startTime,
        ?Carbon $endTime,
        ?int $maxParticipants,
        ?int $currentParticipants,
        ?float $feeAmount,
        ?string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (int) ($retreatCategoryId ?? 0),
            (string) ($retreatName ?? ''),
            (string) ($slug ?? ''),
            $description,
            (string) ($content ?? ''),
            $startTime ?? Carbon::now(),
            $endTime ?? Carbon::now(),
            $maxParticipants,
            (int) ($currentParticipants ?? 0),
            (float) ($feeAmount ?? 0.0),
            (string) ($status ?? ''),
            $thumbnail,
            $banner,
            $avatar,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $retreatCategoryId,
        ?string $retreatName,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?Carbon $startTime,
        ?Carbon $endTime,
        ?int $maxParticipants,
        ?int $currentParticipants,
        ?float $feeAmount,
        ?string $status,
        ?string $thumbnail,
        ?string $banner,
        ?string $avatar,
        ?int $updatedBy,
        int $version = 1
    ): self {
        return new self(
            $id,
            (int) ($retreatCategoryId ?? 0),
            (string) ($retreatName ?? ''),
            (string) ($slug ?? ''),
            $description,
            (string) ($content ?? ''),
            $startTime ?? Carbon::now(),
            $endTime ?? Carbon::now(),
            $maxParticipants,
            (int) ($currentParticipants ?? 0),
            (float) ($feeAmount ?? 0.0),
            (string) ($status ?? ''),
            $thumbnail,
            $banner,
            $avatar,
            null,
            null,
            null,
            null,
            $updatedBy,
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
            retreatCategoryId: (int) ($attributes['retreat_category_id'] ?? 0),
            retreatName: (string) ($attributes['retreat_name'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            content: (string) ($attributes['content'] ?? ''),
            startTime: self::parseNullableCarbon($attributes['start_time'] ?? null) ?? Carbon::now(),
            endTime: self::parseNullableCarbon($attributes['end_time'] ?? null) ?? Carbon::now(),
            maxParticipants: self::parseNullableInt($attributes['max_participants'] ?? null),
            currentParticipants: (int) ($attributes['current_participants'] ?? 0),
            feeAmount: (float) ($attributes['fee_amount'] ?? 0.0),
            status: (string) ($attributes['status'] ?? ''),
            thumbnail: isset($attributes['thumbnail']) ? (string) $attributes['thumbnail'] : null,
            banner: isset($attributes['banner']) ? (string) $attributes['banner'] : null,
            avatar: isset($attributes['avatar']) ? (string) $attributes['avatar'] : null,
            deletedAt: $audit->getDeletedAt(),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            version: (int) ($attributes['version'] ?? 1),
            categoryName: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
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
