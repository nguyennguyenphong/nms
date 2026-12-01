<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

/**
 * Class CharityActivity Domain Entity
 *
 * Encapsulates core business rules for a charity activity.
 */
class CharityActivity
{
    private int $id;

    private string $code;

    private ?int $fund_id;

    private string $type;

    private string $title;

    private string $slug;

    private ?string $description;

    private string $content;

    private ?string $start_date;

    private ?string $end_date;

    private ?float $target_amount;

    private float $raised_amount;

    private ?string $address;

    private string $status;

    private ?string $thumbnail;

    private ?string $banner;

    private ?array $content_setting;

    private ?array $tags;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $fund_name;

    private ?string $fund_code;

    public function __construct(
        int $id,
        string $code,
        ?int $fund_id,
        string $title,
        string $slug,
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
        ?string $fund_code = null,
        string $type = 'difficult_circumstances',
        ?string $address = null,
        ?array $tags = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->fund_id = $fund_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->target_amount = $target_amount;
        $this->raised_amount = $raised_amount;
        $this->status = $status;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->content_setting = $content_setting;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->fund_name = $fund_name;
        $this->fund_code = $fund_code;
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
        string $code,
        ?int $fund_id,
        string $title,
        string $slug,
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
            code: $code,
            fund_id: $fund_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            start_date: $start_date,
            end_date: $end_date,
            target_amount: $target_amount,
            raised_amount: 0,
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
        string $code,
        ?int $fund_id,
        string $title,
        string $slug,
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
            code: $code,
            fund_id: $fund_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            start_date: $start_date,
            end_date: $end_date,
            target_amount: $target_amount,
            raised_amount: 0,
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

    public function getId(): int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getFundId(): ?int
    {
        return $this->fund_id;
    }

    public function getTitle(): string
    {
        return $this->title;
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

    public function getStartDate(): ?string
    {
        return $this->start_date;
    }

    public function getEndDate(): ?string
    {
        return $this->end_date;
    }

    public function getTargetAmount(): ?float
    {
        return $this->target_amount;
    }

    public function getRaisedAmount(): float
    {
        return $this->raised_amount;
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

    public function getFundName(): ?string
    {
        return $this->fund_name;
    }

    public function getFundCode(): ?string
    {
        return $this->fund_code;
    }

    public function getContentSetting(): ?array
    {
        return $this->content_setting;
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
