<?php

namespace App\Modules\Admin\Presentation\ViewModels\Retreat;

use JsonSerializable;

/**
 * Presentation ViewModel for Retreat.
 */
class RetreatViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $retreat_category_id,
        public readonly ?string $retreat_name,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly ?string $start_time,
        public readonly ?string $end_time,
        public readonly ?int $max_participants,
        public readonly ?int $current_participants,
        public readonly ?int $fee_amount,
        public readonly ?string $status,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?string $avatar,
        public readonly int $version = 1,
        public readonly ?string $deleted_at = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $created_code = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $updated_code = null,
        public readonly ?string $category_name = null,
        public readonly ?string $category_code = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            retreat_category_id: $entity->getRetreatCategoryId(),
            retreat_name: $entity->getRetreatName(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            start_time: $entity->getStartTime()?->toDateTimeString(),
            end_time: $entity->getEndTime()?->toDateTimeString(),
            max_participants: $entity->getMaxParticipants(),
            current_participants: $entity->getCurrentParticipants(),
            fee_amount: $entity->getFeeAmount(),
            status: $entity->getStatus(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            avatar: $entity->getAvatar(),
            version: method_exists($entity, 'getVersion') ? $entity->getVersion() : 1,
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode(),
            category_name: method_exists($entity, 'getCategoryName') ? $entity->getCategoryName() : null,
            category_code: method_exists($entity, 'getCategoryCode') ? $entity->getCategoryCode() : null
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'retreat_category_id' => $this->retreat_category_id,
            'retreat_name' => $this->retreat_name,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'start_time_formatted' => format_datetime($this->start_time),
            'end_time_formatted' => format_datetime($this->end_time),
            'max_participants' => $this->max_participants ?? 0,
            'current_participants' => $this->current_participants ?? 0,
            'fee_amount' => $this->fee_amount ?? 0,
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'published', 'active' => 'Công khai',
                'ongoing' => 'Đang diễn ra',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                default => 'Lưu nháp',
            },
            'status_badge' => match ($this->status) {
                'published', 'active' => 'success',
                'ongoing' => 'info',
                'completed' => 'secondary',
                'cancelled' => 'danger',
                default => 'warning',
            },
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'avatar' => $this->avatar,
            'version' => $this->version,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'category_name' => $this->category_name,
            'category_code' => $this->category_code,
            'detail_url' => $this->code ? route('admin.retreat.detail', $this->code) : null,
            'category_url' => $this->category_code ? route('admin.retreat-category.detail', $this->category_code) : null,
            'delete_url' => $this->code ? route('admin.retreat.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
