<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign;

use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Modules\Admin\Domain\Enums\NotificationCampaignStatus;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Domain\Enums\NotificationScheduleType;
use App\Modules\Admin\Domain\Enums\NotificationTargetType;
use JsonSerializable;

class TempleNotificationCampaignViewModel implements JsonSerializable
{
    /**
     * @param  array<string, mixed>|null  $segmentFilter
     */
    public function __construct(
        public readonly int $id,
        public readonly int $notificationCategoryId,
        public readonly int $templateId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly string $targetType,
        public readonly ?array $segmentFilter,
        public readonly int $recipientCount,
        public readonly int $sentCount,
        public readonly int $deliveredCount,
        public readonly int $failedCount,
        public readonly int $openedCount,
        public readonly int $clickedCount,
        public readonly string $scheduleType,
        public readonly ?string $scheduledAt,
        public readonly ?string $recurrencePattern,
        public readonly string $status,
        public readonly int $version,
        public readonly ?string $sentAt,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdBy,
        public readonly ?string $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly ?string $categoryName,
        public readonly ?string $templateTitle,
    ) {}

    public static function fromEntity(TempleNotificationCampaignEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            notificationCategoryId: $entity->getNotificationCategoryId(),
            templateId: $entity->getTemplateId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            channel: $entity->getChannel(),
            targetType: $entity->getTargetType(),
            segmentFilter: $entity->getSegmentFilter(),
            recipientCount: $entity->getRecipientCount(),
            sentCount: $entity->getSentCount(),
            deliveredCount: $entity->getDeliveredCount(),
            failedCount: $entity->getFailedCount(),
            openedCount: $entity->getOpenedCount(),
            clickedCount: $entity->getClickedCount(),
            scheduleType: $entity->getScheduleType(),
            scheduledAt: $entity->getScheduledAt(),
            recurrencePattern: $entity->getRecurrencePattern(),
            status: $entity->getStatus(),
            version: $entity->getVersion(),
            sentAt: $entity->getSentAt(),
            deletedAt: $entity->getDeletedAt(),
            createdAt: $entity->getCreatedAt(),
            updatedAt: $entity->getUpdatedAt(),
            createdBy: $entity->getCreatedBy() !== null ? (string) $entity->getCreatedBy() : null,
            updatedBy: $entity->getUpdatedBy() !== null ? (string) $entity->getUpdatedBy() : null,
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            categoryName: $entity->getCategoryName(),
            templateTitle: $entity->getTemplateTitle(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $statusEnum = NotificationCampaignStatus::tryFrom($this->status);
        $channelEnum = NotificationChannel::tryFrom($this->channel);
        $targetTypeEnum = NotificationTargetType::tryFrom($this->targetType);
        $scheduleTypeEnum = NotificationScheduleType::tryFrom($this->scheduleType);

        return [
            'id' => $this->id,
            'notification_category_id' => $this->notificationCategoryId,
            'template_id' => $this->templateId,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'channel' => $this->channel,
            'target_type' => $this->targetType,
            'segment_filter' => $this->segmentFilter,
            'recipient_count' => $this->recipientCount,
            'sent_count' => $this->sentCount,
            'delivered_count' => $this->deliveredCount,
            'failed_count' => $this->failedCount,
            'opened_count' => $this->openedCount,
            'clicked_count' => $this->clickedCount,
            'schedule_type' => $this->scheduleType,
            'scheduled_at' => $this->scheduledAt,
            'recurrence_pattern' => $this->recurrencePattern,
            'status' => $this->status,
            'version' => $this->version,
            'sent_at' => $this->sentAt,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'category_name' => $this->categoryName,
            'template_title' => $this->templateTitle,
            'status_label' => $statusEnum?->label() ?? NotificationCampaignStatus::DRAFT->label(),
            'status_badge' => $statusEnum?->badge() ?? NotificationCampaignStatus::DRAFT->badge(),
            'channel_label' => $channelEnum?->label() ?? $this->channel,
            'target_type_label' => $targetTypeEnum?->label() ?? $this->targetType,
            'schedule_type_label' => $scheduleTypeEnum?->label() ?? $this->scheduleType,
            'created_at_formatted' => formatDatetime($this->createdAt),
            'updated_at_formatted' => formatDatetime($this->updatedAt),
            'scheduled_at_formatted' => $this->scheduledAt ? formatDatetime($this->scheduledAt) : null,
            'sent_at_formatted' => $this->sentAt ? formatDatetime($this->sentAt) : null,
            'detail_url' => route('admin.temple-notification-campaign.detail', $this->id),
            'delete_confirmation_url' => route('admin.temple-notification-campaign.confirmDelete', $this->id),
            'delete_url' => route('admin.temple-notification-campaign.delete', $this->id),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
