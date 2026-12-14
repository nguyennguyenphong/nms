<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple notification template.
 */
class TempleNotificationTemplate extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $name;

    private ?string $description;

    private string $channel;

    private ?string $subject;

    private ?string $emailContent;

    private ?string $smsContent;

    private ?string $pushContent;

    private ?string $inAppContent;

    /**
     * @var array<string, mixed>|null
     */
    private ?array $variables;

    private ?string $createdName;

    private ?string $updatedName;

    private ?string $slug;

    /**
     * @param  array<string, mixed>|null  $variables
     */
    public function __construct(
        int $id,
        string $name,
        ?string $description,
        string $channel,
        ?string $subject,
        ?string $email_content,
        ?string $sms_content,
        ?string $push_content,
        ?string $in_app_content,
        ?array $variables,
        bool $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $slug = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->channel = $channel;
        $this->subject = $subject;
        $this->emailContent = $email_content;
        $this->smsContent = $sms_content;
        $this->pushContent = $push_content;
        $this->inAppContent = $in_app_content;
        $this->variables = $variables;
        $this->isActive = $is_active;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
        $this->slug = $slug;
    }

    /**
     * @param  array<string, mixed>|null  $variables
     */
    public static function create(
        ?string $name,
        ?string $description,
        ?string $channel,
        ?string $subject,
        ?string $email_content,
        ?string $sms_content,
        ?string $push_content,
        ?string $in_app_content,
        ?array $variables,
        ?bool $is_active,
        ?int $created_by,
        ?int $updated_by,
        ?string $slug = null
    ): self {
        return new self(
            0,
            (string) ($name ?? ''),
            $description,
            (string) ($channel ?? ''),
            $subject,
            $email_content,
            $sms_content,
            $push_content,
            $in_app_content,
            $variables,
            (bool) ($is_active ?? true),
            null,
            null,
            null,
            $created_by,
            $updated_by,
            slug: $slug
        );
    }

    /**
     * @param  array<string, mixed>|null  $variables
     */
    public static function update(
        int $id,
        ?string $name,
        ?string $description,
        ?string $channel,
        ?string $subject,
        ?string $email_content,
        ?string $sms_content,
        ?string $push_content,
        ?string $in_app_content,
        ?array $variables,
        ?bool $is_active,
        ?int $updated_by,
        ?string $slug = null
    ): self {
        return new self(
            $id,
            (string) ($name ?? ''),
            $description,
            (string) ($channel ?? ''),
            $subject,
            $email_content,
            $sms_content,
            $push_content,
            $in_app_content,
            $variables,
            (bool) ($is_active ?? true),
            null,
            null,
            null,
            null,
            $updated_by,
            slug: $slug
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
            name: (string) ($attributes['name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            channel: (string) ($attributes['channel'] ?? ''),
            subject: self::normalizeNullableString($attributes['subject'] ?? null),
            email_content: isset($attributes['email_content']) ? (string) $attributes['email_content'] : null,
            sms_content: isset($attributes['sms_content']) ? (string) $attributes['sms_content'] : null,
            push_content: isset($attributes['push_content']) ? (string) $attributes['push_content'] : null,
            in_app_content: isset($attributes['in_app_content']) ? (string) $attributes['in_app_content'] : null,
            variables: is_array($attributes['variables'] ?? null) ? $attributes['variables'] : null,
            is_active: (bool) ($attributes['is_active'] ?? true),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
        );
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getEmailContent(): ?string
    {
        return $this->emailContent;
    }

    public function getSmsContent(): ?string
    {
        return $this->smsContent;
    }

    public function getPushContent(): ?string
    {
        return $this->pushContent;
    }

    public function getInAppContent(): ?string
    {
        return $this->inAppContent;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getVariables(): ?array
    {
        return $this->variables;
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
}
