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
        ?string $emailContent,
        ?string $smsContent,
        ?string $pushContent,
        ?string $inAppContent,
        ?array $variables,
        bool $isActive,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
        ?string $slug = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->channel = $channel;
        $this->subject = $subject;
        $this->emailContent = $emailContent;
        $this->smsContent = $smsContent;
        $this->pushContent = $pushContent;
        $this->inAppContent = $inAppContent;
        $this->variables = $variables;
        $this->isActive = $isActive;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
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
        ?string $emailContent,
        ?string $smsContent,
        ?string $pushContent,
        ?string $inAppContent,
        ?array $variables,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $slug = null
    ): self {
        return new self(
            0,
            (string) ($name ?? ''),
            $description,
            (string) ($channel ?? ''),
            $subject,
            $emailContent,
            $smsContent,
            $pushContent,
            $inAppContent,
            $variables,
            (bool) ($isActive ?? true),
            null,
            null,
            null,
            $createdBy,
            $updatedBy,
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
        ?string $emailContent,
        ?string $smsContent,
        ?string $pushContent,
        ?string $inAppContent,
        ?array $variables,
        ?bool $isActive,
        ?int $updatedBy,
        ?string $slug = null
    ): self {
        return new self(
            $id,
            (string) ($name ?? ''),
            $description,
            (string) ($channel ?? ''),
            $subject,
            $emailContent,
            $smsContent,
            $pushContent,
            $inAppContent,
            $variables,
            (bool) ($isActive ?? true),
            null,
            null,
            null,
            null,
            $updatedBy,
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
            emailContent: isset($attributes['email_content']) ? (string) $attributes['email_content'] : null,
            smsContent: isset($attributes['sms_content']) ? (string) $attributes['sms_content'] : null,
            pushContent: isset($attributes['push_content']) ? (string) $attributes['push_content'] : null,
            inAppContent: isset($attributes['in_app_content']) ? (string) $attributes['in_app_content'] : null,
            variables: is_array($attributes['variables'] ?? null) ? $attributes['variables'] : null,
            isActive: (bool) ($attributes['is_active'] ?? true),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
