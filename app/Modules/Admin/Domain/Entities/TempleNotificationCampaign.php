<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class TempleNotificationCampaign
{
    private int $id;

    private ?string $code;

    private int $notification_category_id;

    private ?int $template_id;

    private string $title;

    private ?string $slug;

    private ?string $description;

    private string $channel;

    private string $target_type;

    private ?array $segment_filter;

    private int $recipient_count;

    private int $sent_count;

    private int $delivered_count;

    private int $failed_count;

    private int $opened_count;

    private int $clicked_count;

    private string $schedule_type;

    private ?Carbon $scheduled_at;

    private ?string $recurrence_pattern;

    private string $status;

    private int $version;

    private ?Carbon $sent_at;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?string $created_by;

    private ?string $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $created_code;

    private ?string $updated_code;

    private ?string $category_name;

    private ?string $template_title;

    public function __construct(
        int $id,
        ?string $code,
        int $notification_category_id,
        ?int $template_id,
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
        ?string $created_by,
        ?string $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $created_code = null,
        ?string $updated_code = null,
        ?string $category_name = null,
        ?string $template_title = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->notification_category_id = $notification_category_id;
        $this->template_id = $template_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->channel = $channel;
        $this->target_type = $target_type;
        $this->segment_filter = $segment_filter;
        $this->recipient_count = $recipient_count;
        $this->sent_count = $sent_count;
        $this->delivered_count = $delivered_count;
        $this->failed_count = $failed_count;
        $this->opened_count = $opened_count;
        $this->clicked_count = $clicked_count;
        $this->schedule_type = $schedule_type;
        $this->scheduled_at = $scheduled_at;
        $this->recurrence_pattern = $recurrence_pattern;
        $this->status = $status;
        $this->version = $version;
        $this->sent_at = $sent_at;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->created_code = $created_code;
        $this->updated_code = $updated_code;
        $this->category_name = $category_name;
        $this->template_title = $template_title;
    }

    /**
     * Validate business logic invariants for campaign creation and update.
     *
     * @throws BusinessException
     */
    private static function validateBusinessLogic(
        string $title,
        int $notification_category_id
    ): void {
        if (strlen(trim($title)) < 3) {
            throw new BusinessException('Campaign title is too short (minimum 3 characters)');
        }
        if ($notification_category_id <= 0) {
            throw new BusinessException('Invalid notification category selection');
        }
    }

    public static function create(
        ?string $code,
        int $notification_category_id,
        ?int $template_id,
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
        ?string $created_by,
        ?string $updated_by
    ): self {
        self::validateBusinessLogic($title, $notification_category_id);

        return new self(
            id: 0,
            code: $code,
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

    public static function update(
        int $id,
        string $code,
        int $notification_category_id,
        ?int $template_id,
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
        ?string $updated_by
    ): self {
        self::validateBusinessLogic($title, $notification_category_id);

        return new self(
            id: $id,
            code: $code,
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

    public function getId(): int
    {
        return $this->id;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getNotificationCategoryId(): int
    {
        return $this->notification_category_id;
    }

    public function getTemplateId(): ?int
    {
        return $this->template_id;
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
        return $this->target_type;
    }

    public function getSegmentFilter(): ?array
    {
        return $this->segment_filter;
    }

    public function getRecipientCount(): int
    {
        return $this->recipient_count;
    }

    public function getSentCount(): int
    {
        return $this->sent_count;
    }

    public function getDeliveredCount(): int
    {
        return $this->delivered_count;
    }

    public function getFailedCount(): int
    {
        return $this->failed_count;
    }

    public function getOpenedCount(): int
    {
        return $this->opened_count;
    }

    public function getClickedCount(): int
    {
        return $this->clicked_count;
    }

    public function getScheduleType(): string
    {
        return $this->schedule_type;
    }

    public function getScheduledAt(): ?string
    {
        return $this->scheduled_at?->format('d-m-Y H:i:s');
    }

    public function getScheduledAtCarbon(): ?Carbon
    {
        return $this->scheduled_at;
    }

    public function getRecurrencePattern(): ?string
    {
        return $this->recurrence_pattern;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getSentAt(): ?string
    {
        return $this->sent_at?->format('d-m-Y H:i:s');
    }

    public function getDeletedAt(): ?string
    {
        return $this->deleted_at?->format('d-m-Y H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at?->format('d-m-Y H:i:s');
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at?->format('d-m-Y H:i:s');
    }

    public function getCreatedBy(): ?string
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?string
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

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }

    public function getTemplateTitle(): ?string
    {
        return $this->template_title;
    }
}
