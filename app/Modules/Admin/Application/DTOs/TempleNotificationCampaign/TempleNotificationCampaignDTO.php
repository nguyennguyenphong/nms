<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleNotificationCampaign;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;
use Carbon\Carbon;

/** Data transfer object for TempleNotificationCampaign operations. */
class TempleNotificationCampaignDTO extends BaseDTO
{
    /**
     * @param  array<string, mixed>|null  $segmentFilter
     */
    public function __construct(
        public readonly int $notificationCategoryId,
        public readonly int $templateId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly string $targetType,
        public readonly ?array $segmentFilter,
        public readonly string $scheduleType,
        public readonly ?Carbon $scheduledAt,
        public readonly ?string $recurrencePattern,
        public readonly string $status,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        $scheduledAt = ! empty($data['scheduled_at']) ? Carbon::parse($data['scheduled_at']) : null;

        return new self(
            notificationCategoryId: (int) $data['notification_category_id'],
            templateId: (int) $data['template_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: $data['description'] ?? null,
            channel: (string) ($data['channel'] ?? 'email'),
            targetType: (string) ($data['target_type'] ?? 'none'),
            segmentFilter: is_array($data['segment_filter'] ?? null) ? $data['segment_filter'] : null,
            scheduleType: (string) ($data['schedule_type'] ?? 'immediate'),
            scheduledAt: $scheduledAt,
            recurrencePattern: $data['recurrence_pattern'] ?? null,
            status: (string) ($data['status'] ?? 'draft'),
            createdBy: $userId,
            updatedBy: $userId,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        $scheduledAt = ! empty($data['scheduled_at']) ? Carbon::parse($data['scheduled_at']) : null;

        return new self(
            id: $id,
            notificationCategoryId: (int) $data['notification_category_id'],
            templateId: (int) $data['template_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: $data['description'] ?? null,
            channel: (string) ($data['channel'] ?? 'email'),
            targetType: (string) ($data['target_type'] ?? 'none'),
            segmentFilter: is_array($data['segment_filter'] ?? null) ? $data['segment_filter'] : null,
            scheduleType: (string) ($data['schedule_type'] ?? 'immediate'),
            scheduledAt: $scheduledAt,
            recurrencePattern: $data['recurrence_pattern'] ?? null,
            status: (string) ($data['status'] ?? 'draft'),
            version: (int) ($data['version'] ?? 1),
            updatedBy: $userId,
            operation: 'update',
        );
    }
}
