<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Class CharityActivity Domain Entity
 *
 * Encapsulates core business rules for a charity activity.
 */
class CharityActivity extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private ?int $fundId;

    private string $type;

    private string $title;

    private ?string $slug;

    private ?string $description;

    private string $content;

    private ?string $startDate;

    private ?string $endDate;

    private ?float $targetAmount;

    private float $raisedAmount;

    private ?string $address;

    private string $status;

    private ?string $thumbnail;

    private ?string $banner;

    private ?array $contentSetting;

    private ?array $tags;

    private ?string $createdName;

    private ?string $updatedName;

    private ?string $fundName;

    public function __construct(
        int $id,
        ?int $fundId,
        string $title,
        ?string $slug,
        ?string $description,
        string $content,
        ?string $startDate,
        ?string $endDate,
        ?float $targetAmount,
        float $raisedAmount,
        string $status,
        ?string $thumbnail,
        ?string $banner = null,
        ?array $contentSetting = null,
        int $version = 1,
        ?Carbon $deletedAt = null,
        ?Carbon $createdAt = null,
        ?Carbon $updatedAt = null,
        ?int $createdBy = null,
        ?int $updatedBy = null,
        ?string $createdName = null,
        ?string $updatedName = null,
        ?string $fundName = null,
        string $type = 'difficult_circumstances',
        ?string $address = null,
        ?array $tags = null
    ) {
        $this->id = $id;
        $this->fundId = $fundId;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->targetAmount = $targetAmount;
        $this->raisedAmount = $raisedAmount;
        $this->status = $status;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->contentSetting = $contentSetting;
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
        $this->fundName = $fundName;
        $this->type = $type;
        $this->address = $address;
        $this->tags = $tags;
    }

    private static function validateBusinessLogic(string $title): void
    {
        if (empty(trim($title))) {
            throw new BusinessException('Activity title cannot be empty');
        }
    }

    public static function create(
        ?int $fundId,
        string $title,
        ?string $slug,
        ?string $description,
        string $content,
        ?string $startDate,
        ?string $endDate,
        ?float $targetAmount,
        string $status,
        ?string $thumbnail,
        ?string $banner = null,
        ?array $contentSetting = null,
        int $version = 1,
        ?int $createdBy = null,
        ?int $updatedBy = null,
        string $type = 'difficult_circumstances',
        ?string $address = null,
        ?array $tags = null
    ): self {
        self::validateBusinessLogic($title);

        return new self(
            id: 0,
            fundId: $fundId,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            startDate: $startDate,
            endDate: $endDate,
            targetAmount: $targetAmount,
            raisedAmount: 0.0,
            status: $status,
            thumbnail: $thumbnail,
            banner: $banner,
            contentSetting: $contentSetting,
            version: $version,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            type: $type,
            address: $address,
            tags: $tags
        );
    }

    public static function update(
        int $id,
        ?int $fundId,
        string $title,
        ?string $slug,
        ?string $description,
        string $content,
        ?string $startDate,
        ?string $endDate,
        ?float $targetAmount,
        string $status,
        ?string $thumbnail,
        ?string $banner = null,
        ?array $contentSetting = null,
        int $version = 1,
        ?int $updatedBy = null,
        string $type = 'difficult_circumstances',
        ?string $address = null,
        ?array $tags = null
    ): self {
        self::validateBusinessLogic($title);

        return new self(
            id: $id,
            fundId: $fundId,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            startDate: $startDate,
            endDate: $endDate,
            targetAmount: $targetAmount,
            raisedAmount: 0.0,
            status: $status,
            thumbnail: $thumbnail,
            banner: $banner,
            contentSetting: $contentSetting,
            version: $version,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy,
            type: $type,
            address: $address,
            tags: $tags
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
            fundId: self::parseNullableInt($attributes['fund_id'] ?? null),
            title: (string) ($attributes['title'] ?? ''),
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            content: (string) ($attributes['content'] ?? ''),
            startDate: self::normalizeNullableString($attributes['start_date'] ?? null),
            endDate: self::normalizeNullableString($attributes['end_date'] ?? null),
            targetAmount: self::parseNullableFloat($attributes['target_amount'] ?? null),
            raisedAmount: (float) ($attributes['raised_amount'] ?? 0),
            status: (string) ($attributes['status'] ?? ''),
            thumbnail: self::normalizeNullableString($attributes['thumbnail'] ?? null),
            banner: self::normalizeNullableString($attributes['banner'] ?? null),
            contentSetting: isset($attributes['content_setting']) && is_array($attributes['content_setting']) ? $attributes['content_setting'] : null,
            version: (int) ($attributes['version'] ?? 1),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
            fundName: self::normalizeNullableString($attributes['fund_name'] ?? null),
            type: (string) ($attributes['type'] ?? 'difficult_circumstances'),
            address: self::normalizeNullableString($attributes['address'] ?? null),
            tags: isset($attributes['tags']) && is_array($attributes['tags']) ? $attributes['tags'] : null,
        );
    }

    public function getFundId(): ?int
    {
        return $this->fundId;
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

    public function getContent(): string
    {
        return $this->content;
    }

    public function getStartDate(): ?string
    {
        return $this->startDate;
    }

    public function getEndDate(): ?string
    {
        return $this->endDate;
    }

    public function getTargetAmount(): ?float
    {
        return $this->targetAmount;
    }

    public function getRaisedAmount(): float
    {
        return $this->raisedAmount;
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

    public function getFundName(): ?string
    {
        return $this->fundName;
    }

    public function getContentSetting(): ?array
    {
        return $this->contentSetting;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getTags(): ?array
    {
        return $this->tags;
    }
}
