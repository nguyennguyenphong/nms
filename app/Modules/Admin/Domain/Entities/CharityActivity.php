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
        ?int $fund_id,
        string $title,
        ?string $slug,
        ?string $description,
        string $content,
        ?string $start_date,
        ?string $end_date,
        ?float $target_amount,
        float $raised_amount,
        string $status,
        ?string $thumbnail,
        ?string $banner = null,
        ?array $content_setting = null,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $fund_name = null,
        string $type = 'difficult_circumstances',
        ?string $address = null,
        ?array $tags = null
    ) {
        $this->id = $id;
        $this->fundId = $fund_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->startDate = $start_date;
        $this->endDate = $end_date;
        $this->targetAmount = $target_amount;
        $this->raisedAmount = $raised_amount;
        $this->status = $status;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->contentSetting = $content_setting;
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
        $this->fundName = $fund_name;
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
        ?int $fund_id,
        string $title,
        ?string $slug,
        ?string $description,
        string $content,
        ?string $start_date,
        ?string $end_date,
        ?float $target_amount,
        string $status,
        ?string $thumbnail,
        ?string $banner = null,
        ?array $content_setting = null,
        int $version = 1,
        ?int $created_by = null,
        ?int $updated_by = null,
        string $type = 'difficult_circumstances',
        ?string $address = null,
        ?array $tags = null
    ): self {
        self::validateBusinessLogic($title);

        return new self(
            id: 0,
            fund_id: $fund_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            start_date: $start_date,
            end_date: $end_date,
            target_amount: $target_amount,
            raised_amount: 0.0,
            status: $status,
            thumbnail: $thumbnail,
            banner: $banner,
            content_setting: $content_setting,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by,
            type: $type,
            address: $address,
            tags: $tags
        );
    }

    public static function update(
        int $id,
        ?int $fund_id,
        string $title,
        ?string $slug,
        ?string $description,
        string $content,
        ?string $start_date,
        ?string $end_date,
        ?float $target_amount,
        string $status,
        ?string $thumbnail,
        ?string $banner = null,
        ?array $content_setting = null,
        int $version = 1,
        ?int $updated_by = null,
        string $type = 'difficult_circumstances',
        ?string $address = null,
        ?array $tags = null
    ): self {
        self::validateBusinessLogic($title);

        return new self(
            id: $id,
            fund_id: $fund_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            start_date: $start_date,
            end_date: $end_date,
            target_amount: $target_amount,
            raised_amount: 0.0,
            status: $status,
            thumbnail: $thumbnail,
            banner: $banner,
            content_setting: $content_setting,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by,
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
            fund_id: self::parseNullableInt($attributes['fund_id'] ?? null),
            title: (string) ($attributes['title'] ?? ''),
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            content: (string) ($attributes['content'] ?? ''),
            start_date: self::normalizeNullableString($attributes['start_date'] ?? null),
            end_date: self::normalizeNullableString($attributes['end_date'] ?? null),
            target_amount: self::parseNullableFloat($attributes['target_amount'] ?? null),
            raised_amount: (float) ($attributes['raised_amount'] ?? 0),
            status: (string) ($attributes['status'] ?? ''),
            thumbnail: self::normalizeNullableString($attributes['thumbnail'] ?? null),
            banner: self::normalizeNullableString($attributes['banner'] ?? null),
            content_setting: isset($attributes['content_setting']) && is_array($attributes['content_setting']) ? $attributes['content_setting'] : null,
            version: (int) ($attributes['version'] ?? 1),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
            fund_name: self::normalizeNullableString($attributes['fund_name'] ?? null),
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
