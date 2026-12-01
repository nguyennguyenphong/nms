<?php

namespace App\Modules\Admin\Application\DTOs\TempleNotificationCampaign;

use Carbon\Carbon;

/** Data transfer object for TempleNotificationCampaign operations. */
class TempleNotificationCampaignDTO
{
    public function __construct(
        public readonly int $notification_category_id,
        public readonly ?int $template_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly string $target_type,
        public readonly ?array $segment_filter,
        public readonly string $schedule_type,
        public readonly ?Carbon $scheduled_at,
        public readonly ?string $recurrence_pattern,
        public readonly string $status,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?string $code = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        $scheduledAt = ! empty($data['scheduled_at']) ? Carbon::parse($data['scheduled_at']) : null;

        return new self(
            notification_category_id: (int) $data['notification_category_id'],
            template_id: ! empty($data['template_id']) ? (int) $data['template_id'] : null,
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            description: $data['description'] ?? null,
            channel: $data['channel'] ?? 'email',
            target_type: $data['target_type'] ?? 'none',
            segment_filter: is_array($data['segment_filter'] ?? null) ? $data['segment_filter'] : null,
            schedule_type: $data['schedule_type'] ?? 'immediate',
            scheduled_at: $scheduledAt,
            recurrence_pattern: $data['recurrence_pattern'] ?? null,
            status: $data['status'] ?? 'draft',
            created_by: $userId,
            updated_by: $userId,
            operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, string $code, ?int $userId): self
    {
        $scheduledAt = ! empty($data['scheduled_at']) ? Carbon::parse($data['scheduled_at']) : null;

        return new self(
            code: $code,
            notification_category_id: (int) $data['notification_category_id'],
            template_id: ! empty($data['template_id']) ? (int) $data['template_id'] : null,
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            description: $data['description'] ?? null,
            channel: $data['channel'] ?? 'email',
            target_type: $data['target_type'] ?? 'none',
            segment_filter: is_array($data['segment_filter'] ?? null) ? $data['segment_filter'] : null,
            schedule_type: $data['schedule_type'] ?? 'immediate',
            scheduled_at: $scheduledAt,
            recurrence_pattern: $data['recurrence_pattern'] ?? null,
            status: $data['status'] ?? 'draft',
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId,
            operation: 'update');
    }
}
