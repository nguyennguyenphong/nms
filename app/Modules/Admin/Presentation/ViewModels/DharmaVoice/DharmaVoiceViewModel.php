<?php

namespace App\Modules\Admin\Presentation\ViewModels\DharmaVoice;

use JsonSerializable;

class DharmaVoiceViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly int $category_id,
        public readonly ?int $monastic_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly string $type,
        public readonly ?int $duration,
        public readonly int $view_count,
        public readonly int $is_featured,
        public readonly string $status,
        public readonly ?string $thumbnail,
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
        public readonly ?string $category_code = null,
        public readonly ?string $monastic_name = null,
        public readonly ?string $media_url = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            category_id: $entity->getCategoryId(),
            monastic_id: $entity->getMonasticId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: method_exists($entity, 'getContent') ? $entity->getContent() : null,
            type: $entity->getType(),
            media_url: $entity->getMediaUrl(),
            duration: $entity->getDuration(),
            view_count: $entity->getViewCount(),
            is_featured: $entity->getIsFeatured(),
            status: $entity->getStatus(),
            thumbnail: $entity->getThumbnail(),
            version: method_exists($entity, 'getVersion') ? $entity->getVersion() : 1,
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: method_exists($entity, 'getCreatedCode') ? $entity->getCreatedCode() : null,
            updated_name: $entity->getUpdatedName(),
            updated_code: method_exists($entity, 'getUpdatedCode') ? $entity->getUpdatedCode() : null,
            category_name: $entity->getCategoryName(),
            category_code: $entity->getCategoryCode(),
            monastic_name: $entity->getMonasticName()
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'category_id' => $this->category_id,
            'monastic_id' => $this->monastic_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'type' => $this->type,
            'type_label' => match ($this->type) {
                'video' => 'Video (YouTube)',
                'audio' => 'Audio (MP3)',
                'text' => 'Văn bản (Giáo lý)',
                default => 'Khác',
            },
            'media_url' => $this->media_url,
            'duration' => $this->duration,
            'duration_formatted' => $this->duration ? gmdate('H:i:s', (int) $this->duration) : '-',
            'view_count' => $this->view_count,
            'is_featured' => $this->is_featured,
            'is_featured_label' => $this->is_featured === 1 ? 'Nổi bật' : 'Thường',
            'is_featured_badge' => $this->is_featured === 1 ? 'success' : 'secondary',
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'published' => 'Đã phát hành',
                'archived' => 'Lưu trữ',
                default => 'Bản nháp',
            },
            'status_badge' => match ($this->status) {
                'published' => 'success',
                'archived' => 'danger',
                default => 'warning',
            },
            'thumbnail' => $this->thumbnail,
            'version' => $this->version,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'category_name' => $this->category_name,
            'category_code' => $this->category_code,
            'monastic_name' => $this->monastic_name ?? '-',
            'detail_url' => $this->code ? route('admin.dharma-voice.detail', $this->code) : null,
            'category_url' => $this->category_code ? route('admin.dharma-voice-category.detail', $this->category_code) : null,
            'delete_url' => $this->code ? route('admin.dharma-voice.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
