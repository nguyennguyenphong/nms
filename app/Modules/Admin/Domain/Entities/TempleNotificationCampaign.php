<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Helpers\DateTimeHelper;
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
     * @param  array<string, mixed>|null  $segmentFilter
     */
    public function __construct(
        int $id,
        int $notificationCategoryId,
        int $templateId,
        string $title,
        ?string $slug,
        ?string $description,
        string $channel,
        string $targetType,
        ?array $segmentFilter,
        int $recipientCount,
        int $sentCount,
        int $deliveredCount,
        int $failedCount,
        int $openedCount,
        int $clickedCount,
        string $scheduleType,
        ?Carbon $scheduledAt,
        ?string $recurrencePattern,
        string $status,
        int $version,
        ?Carbon $sentAt,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
        ?string $categoryName = null,
        ?string $templateTitle = null
    ) {
        $this->id = $id;
        $this->notificationCategoryId = $notificationCategoryId;
        $this->templateId = $templateId;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->channel = $channel;
        $this->targetType = $targetType;
        $this->segmentFilter = $segmentFilter;
        $this->recipientCount = $recipientCount;
        $this->sentCount = $sentCount;
        $this->deliveredCount = $deliveredCount;
        $this->failedCount = $failedCount;
        $this->openedCount = $openedCount;
        $this->clickedCount = $clickedCount;
        $this->scheduleType = $scheduleType;
        $this->scheduledAt = $scheduledAt;
        $this->recurrencePattern = $recurrencePattern;
        $this->status = $status;
        $this->version = $version;
        $this->sentAt = $sentAt;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
        $this->categoryName = $categoryName;
        $this->templateTitle = $templateTitle;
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
     * @param  array<string, mixed>|null  $segmentFilter
     */
    public static function create(
        int $notificationCategoryId,
        int $templateId,
        string $title,
        ?string $slug,
        ?string $description,
        string $channel,
        string $targetType,
        ?array $segmentFilter,
        string $scheduleType,
        ?Carbon $scheduledAt,
        ?string $recurrencePattern,
        string $status,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        self::validateBusinessLogic($title, $notificationCategoryId);

        return new self(
            id: 0,
            notificationCategoryId: $notificationCategoryId,
            templateId: $templateId,
            title: $title,
            slug: $slug,
            description: $description,
            channel: $channel,
            targetType: $targetType,
            segmentFilter: $segmentFilter,
            recipientCount: 0,
            sentCount: 0,
            deliveredCount: 0,
            failedCount: 0,
            openedCount: 0,
            clickedCount: 0,
            scheduleType: $scheduleType,
            scheduledAt: $scheduledAt,
            recurrencePattern: $recurrencePattern,
            status: $status,
            version: 1,
            sentAt: null,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy
        );
    }

    /**
     * @param  array<string, mixed>|null  $segmentFilter
     */
    public static function update(
        int $id,
        int $notificationCategoryId,
        int $templateId,
        string $title,
        ?string $slug,
        ?string $description,
        string $channel,
        string $targetType,
        ?array $segmentFilter,
        string $scheduleType,
        ?Carbon $scheduledAt,
        ?string $recurrencePattern,
        string $status,
        int $version,
        ?int $updatedBy
    ): self {
        self::validateBusinessLogic($title, $notificationCategoryId);

        return new self(
            id: $id,
            notificationCategoryId: $notificationCategoryId,
            templateId: $templateId,
            title: $title,
            slug: $slug,
            description: $description,
            channel: $channel,
            targetType: $targetType,
            segmentFilter: $segmentFilter,
            recipientCount: 0,
            sentCount: 0,
            deliveredCount: 0,
            failedCount: 0,
            openedCount: 0,
            clickedCount: 0,
            scheduleType: $scheduleType,
            scheduledAt: $scheduledAt,
            recurrencePattern: $recurrencePattern,
            status: $status,
            version: $version,
            sentAt: null,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy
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
            notificationCategoryId: (int) ($attributes['notification_category_id'] ?? 0),
            templateId: (int) ($attributes['template_id'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            channel: (string) ($attributes['channel'] ?? ''),
            targetType: (string) ($attributes['target_type'] ?? ''),
            segmentFilter: is_array($attributes['segment_filter'] ?? null) ? $attributes['segment_filter'] : null,
            recipientCount: (int) ($attributes['recipient_count'] ?? 0),
            sentCount: (int) ($attributes['sent_count'] ?? 0),
            deliveredCount: (int) ($attributes['delivered_count'] ?? 0),
            failedCount: (int) ($attributes['failed_count'] ?? 0),
            openedCount: (int) ($attributes['opened_count'] ?? 0),
            clickedCount: (int) ($attributes['clicked_count'] ?? 0),
            scheduleType: (string) ($attributes['schedule_type'] ?? ''),
            scheduledAt: self::parseNullableCarbon($attributes['scheduled_at'] ?? null),
            recurrencePattern: self::normalizeNullableString($attributes['recurrence_pattern'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            version: (int) ($attributes['version'] ?? 1),
            sentAt: self::parseNullableCarbon($attributes['sent_at'] ?? null),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            categoryName: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
            templateTitle: isset($attributes['template_title']) ? (string) $attributes['template_title'] : null,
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
        return DateTimeHelper::formatNullableDateTime($this->scheduledAt);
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
        return DateTimeHelper::formatNullableDateTime($this->sentAt);
    }

    public function getDeletedAt(): ?string
    {
        return DateTimeHelper::formatNullableDateTime($this->audit->getDeletedAt());
    }

    public function getCreatedAt(): ?string
    {
        return DateTimeHelper::formatNullableDateTime($this->audit->getCreatedAt());
    }

    public function getUpdatedAt(): ?string
    {
        return DateTimeHelper::formatNullableDateTime($this->audit->getUpdatedAt());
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
