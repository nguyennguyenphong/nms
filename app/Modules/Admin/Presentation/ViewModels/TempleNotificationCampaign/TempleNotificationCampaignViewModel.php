<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign;

use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleNotificationCampaignViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $notificationCategoryId,
        public readonly int $templateId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly string $targetType,
        /** @var array<string, mixed>|null */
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
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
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
            'status_label' => match ($this->status) {
                'scheduled' => 'Lên lịch',
                'sending' => 'Đang gửi',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                default => 'Bản nháp',
            },
            'status_badge' => match ($this->status) {
                'scheduled' => 'info',
                'sending' => 'primary',
                'completed' => 'success',
                'cancelled' => 'secondary',
                default => 'warning',
            },
            'created_at_formatted' => self::formatNullableDatetime($this->createdAt),
            'updated_at_formatted' => self::formatNullableDatetime($this->updatedAt),
            'scheduled_at_formatted' => self::formatNullableDatetime($this->scheduledAt),
            'detail_url' => route('admin.temple-notification-campaign.detail', $this->id),
        ];
    }
}
