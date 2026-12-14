<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple notification campaign.
 */
class TempleNotificationCampaign extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private int $notificationCategoryId;

    private int $templateId;

    private string $title;

    private ?string $slug;

    private ?string $description;

    private string $channel;

    private string $targetType;

    /**
     * @var array<string, mixed>|null
     */
    private ?array $segmentFilter;

    private int $recipientCount;

    private int $sentCount;

    private int $deliveredCount;

    private int $failedCount;

    private int $openedCount;

    private int $clickedCount;

    private string $scheduleType;

    private ?Carbon $scheduledAt;

    private ?string $recurrencePattern;

    private string $status;

    private ?Carbon $sentAt;

    private ?string $createdName;

    private ?string $updatedName;

    private ?string $categoryName;

    private ?string $templateTitle;

    /**
     * @param  array<string, mixed>|null  $segment_filter
     */
    public function __construct(
        int $id,
        int $notification_category_id,
        int $template_id,
        string $title,
        ?string $slug,
        ?string $description,
        string $channel,
        string $target_type,
        ?array $segment_filter,
        int $recipient_count,
        int $sent_count,
        int $delivered_count,
        int $failed_count,
        int $opened_count,
        int $clicked_count,
        string $schedule_type,
        ?Carbon $scheduled_at,
        ?string $recurrence_pattern,
        string $status,
        int $version,
        ?Carbon $sent_at,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $category_name = null,
        ?string $template_title = null
    ) {
        $this->id = $id;
        $this->notificationCategoryId = $notification_category_id;
        $this->templateId = $template_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->channel = $channel;
        $this->targetType = $target_type;
        $this->segmentFilter = $segment_filter;
        $this->recipientCount = $recipient_count;
        $this->sentCount = $sent_count;
        $this->deliveredCount = $delivered_count;
        $this->failedCount = $failed_count;
        $this->openedCount = $opened_count;
        $this->clickedCount = $clicked_count;
        $this->scheduleType = $schedule_type;
        $this->scheduledAt = $scheduled_at;
        $this->recurrencePattern = $recurrence_pattern;
        $this->status = $status;
        $this->version = $version;
        $this->sentAt = $sent_at;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
        $this->categoryName = $category_name;
        $this->templateTitle = $template_title;
    }

    /**
     * Validate business logic invariants for campaign creation and update.
     *
     * @throws BusinessException
     */
    private static function validateBusinessLogic(
        string $title,
        int $notificationCategoryId
    ): void {
        if (strlen(trim($title)) < 3) {
            throw new BusinessException('Campaign title is too short (minimum 3 characters)');
        }
        if ($notificationCategoryId <= 0) {
            throw new BusinessException('Invalid notification category selection');
        }
    }

    /**
     * @param  array<string, mixed>|null  $segment_filter
     */
    public static function create(
        int $notification_category_id,
        int $template_id,
        string $title,
        ?string $slug,
        ?string $description,
        string $channel,
        string $target_type,
        ?array $segment_filter,
        string $schedule_type,
        ?Carbon $scheduled_at,
        ?string $recurrence_pattern,
        string $status,
        ?int $created_by,
        ?int $updated_by
    ): self {
        self::validateBusinessLogic($title, $notification_category_id);

        return new self(
            id: 0,
            notification_category_id: $notification_category_id,
            template_id: $template_id,
            title: $title,
            slug: $slug,
            description: $description,
            channel: $channel,
            target_type: $target_type,
            segment_filter: $segment_filter,
            recipient_count: 0,
            sent_count: 0,
            delivered_count: 0,
            failed_count: 0,
            opened_count: 0,
            clicked_count: 0,
            schedule_type: $schedule_type,
            scheduled_at: $scheduled_at,
            recurrence_pattern: $recurrence_pattern,
            status: $status,
            version: 1,
            sent_at: null,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
        );
    }

    /**
     * @param  array<string, mixed>|null  $segment_filter
     */
    public static function update(
        int $id,
        int $notification_category_id,
        int $template_id,
        string $title,
        ?string $slug,
        ?string $description,
        string $channel,
        string $target_type,
        ?array $segment_filter,
        string $schedule_type,
        ?Carbon $scheduled_at,
        ?string $recurrence_pattern,
        string $status,
        int $version,
        ?int $updated_by
    ): self {
        self::validateBusinessLogic($title, $notification_category_id);

        return new self(
            id: $id,
            notification_category_id: $notification_category_id,
            template_id: $template_id,
            title: $title,
            slug: $slug,
            description: $description,
            channel: $channel,
            target_type: $target_type,
            segment_filter: $segment_filter,
            recipient_count: 0,
            sent_count: 0,
            delivered_count: 0,
            failed_count: 0,
            opened_count: 0,
            clicked_count: 0,
            schedule_type: $schedule_type,
            scheduled_at: $scheduled_at,
            recurrence_pattern: $recurrence_pattern,
            status: $status,
            version: $version,
            sent_at: null,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by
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
            notification_category_id: (int) ($attributes['notification_category_id'] ?? 0),
            template_id: (int) ($attributes['template_id'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            channel: (string) ($attributes['channel'] ?? ''),
            target_type: (string) ($attributes['target_type'] ?? ''),
            segment_filter: is_array($attributes['segment_filter'] ?? null) ? $attributes['segment_filter'] : null,
            recipient_count: (int) ($attributes['recipient_count'] ?? 0),
            sent_count: (int) ($attributes['sent_count'] ?? 0),
            delivered_count: (int) ($attributes['delivered_count'] ?? 0),
            failed_count: (int) ($attributes['failed_count'] ?? 0),
            opened_count: (int) ($attributes['opened_count'] ?? 0),
            clicked_count: (int) ($attributes['clicked_count'] ?? 0),
            schedule_type: (string) ($attributes['schedule_type'] ?? ''),
            scheduled_at: self::parseNullableCarbon($attributes['scheduled_at'] ?? null),
            recurrence_pattern: self::normalizeNullableString($attributes['recurrence_pattern'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            version: (int) ($attributes['version'] ?? 1),
            sent_at: self::parseNullableCarbon($attributes['sent_at'] ?? null),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            category_name: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
            template_title: isset($attributes['template_title']) ? (string) $attributes['template_title'] : null,
        );
    }

    public function getNotificationCategoryId(): int
    {
        return $this->notificationCategoryId;
    }

    public function getTemplateId(): int
    {
        return $this->templateId;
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

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getTargetType(): string
    {
        return $this->targetType;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getSegmentFilter(): ?array
    {
        return $this->segmentFilter;
    }

    public function getRecipientCount(): int
    {
        return $this->recipientCount;
    }

    public function getSentCount(): int
    {
        return $this->sentCount;
    }

    public function getDeliveredCount(): int
    {
        return $this->deliveredCount;
    }

    public function getFailedCount(): int
    {
        return $this->failedCount;
    }

    public function getOpenedCount(): int
    {
        return $this->openedCount;
    }

    public function getClickedCount(): int
    {
        return $this->clickedCount;
    }

    public function getScheduleType(): string
    {
        return $this->scheduleType;
    }

    public function getScheduledAt(): ?string
    {
        return $this->scheduledAt?->format('d-m-Y H:i:s');
    }

    public function getScheduledAtCarbon(): ?Carbon
    {
        return $this->scheduledAt;
    }

    public function getRecurrencePattern(): ?string
    {
        return $this->recurrencePattern;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getSentAt(): ?string
    {
        return $this->sentAt?->format('d-m-Y H:i:s');
    }

    public function getDeletedAt(): ?string
    {
        return $this->audit->getDeletedAt()?->format('d-m-Y H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->audit->getCreatedAt()?->format('d-m-Y H:i:s');
    }

    public function getUpdatedAt(): ?string
    {
        return $this->audit->getUpdatedAt()?->format('d-m-Y H:i:s');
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

    public function getTemplateTitle(): ?string
    {
        return $this->templateTitle;
    }
}
