<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign;

use JsonSerializable;

class TempleNotificationCampaignViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly int $notification_category_id,
        public readonly ?int $template_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly string $target_type,
        public readonly ?array $segment_filter,
        public readonly int $recipient_count,
        public readonly int $sent_count,
        public readonly int $delivered_count,
        public readonly int $failed_count,
        public readonly int $opened_count,
        public readonly int $clicked_count,
        public readonly string $schedule_type,
        public readonly ?string $scheduled_at,
        public readonly ?string $recurrence_pattern,
        public readonly string $status,
        public readonly int $version,
        public readonly ?string $sent_at,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?string $created_by,
        public readonly ?string $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_code,
        public readonly ?string $category_name,
        public readonly ?string $template_title
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            notification_category_id: $entity->getNotificationCategoryId(),
            template_id: $entity->getTemplateId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            channel: $entity->getChannel(),
            target_type: $entity->getTargetType(),
            segment_filter: $entity->getSegmentFilter(),
            recipient_count: $entity->getRecipientCount(),
            sent_count: $entity->getSentCount(),
            delivered_count: $entity->getDeliveredCount(),
            failed_count: $entity->getFailedCount(),
            opened_count: $entity->getOpenedCount(),
            clicked_count: $entity->getClickedCount(),
            schedule_type: $entity->getScheduleType(),
            scheduled_at: $entity->getScheduledAt(),
            recurrence_pattern: $entity->getRecurrencePattern(),
            status: $entity->getStatus(),
            version: $entity->getVersion(),
            sent_at: $entity->getSentAt(),
            deleted_at: $entity->getDeletedAt(),
            created_at: $entity->getCreatedAt(),
            updated_at: $entity->getUpdatedAt(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            created_code: $entity->getCreatedCode(),
            updated_code: $entity->getUpdatedCode(),
            category_name: $entity->getCategoryName(),
            template_title: $entity->getTemplateTitle()
        );
    }

    public function toArray(): array
    {
        return array_merge(get_object_vars($this), [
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
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'scheduled_at_formatted' => format_datetime($this->scheduled_at),
            'detail_url' => route('admin.temple-notification-campaign.detail', $this->code),
        ]);
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
