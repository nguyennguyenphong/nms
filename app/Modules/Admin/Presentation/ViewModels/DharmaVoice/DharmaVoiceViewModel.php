<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\DharmaVoice;

use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use App\Modules\Admin\Domain\Enums\DharmaVoiceMediaType;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use JsonSerializable;

class DharmaVoiceViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly int $categoryId,
        public readonly ?int $monasticId,
        public readonly ?string $monasticName,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly string $type,
        public readonly ?string $mediaUrl,
        public readonly ?int $duration,
        public readonly int $viewCount,
        public readonly bool $isFeatured,
        public readonly string $status,
        public readonly ?string $thumbnail,
        public readonly int $version,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdBy = null,
        public readonly ?string $updatedBy = null,
        public readonly ?string $categoryName = null,
    ) {}

    public static function fromEntity(
        DharmaVoiceEntity $entity,
        ?string $createdBy = null,
        ?string $updatedBy = null,
    ): self {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            categoryId: $entity->getCategoryId(),
            monasticId: $entity->getMonasticId(),
            monasticName: $entity->getMonasticDisplayName(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            type: $entity->getType(),
            mediaUrl: $entity->getMediaUrl(),
            duration: $entity->getDuration(),
            viewCount: $entity->getViewCount(),
            isFeatured: $entity->getIsFeatured(),
            status: $entity->getStatus(),
            thumbnail: $entity->getThumbnail(),
            version: $entity->getVersion(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            categoryName: $entity->getCategoryName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $typeEnum = DharmaVoiceMediaType::tryFrom($this->type);
        $statusEnum = PublicationStatus::tryFrom($this->status);
        $createdFormatted = $this->createdAt !== '' ? formatDatetime($this->createdAt) : null;
        $updatedFormatted = $this->updatedAt !== '' ? formatDatetime($this->updatedAt) : null;

        return [
            'id' => $this->id,
            'category_id' => $this->categoryId,
            'monastic_id' => $this->monasticId,
            'monastic_name' => $this->monasticName,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'type' => $this->type,
            'type_label' => $typeEnum?->label() ?? $this->type,
            'media_url' => $this->mediaUrl,
            'duration' => $this->duration,
            'duration_formatted' => $this->duration ? gmdate('H:i:s', $this->duration) : '-',
            'view_count' => $this->viewCount,
            'is_featured' => $this->isFeatured,
            'status' => $this->status,
            'status_label' => $statusEnum?->label() ?? $this->status,
            'status_badge' => $statusEnum?->badge() ?? 'warning',
            'thumbnail' => $this->thumbnail,
            'version' => $this->version,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'creator_name' => $this->createdBy,
            'updater_name' => $this->updatedBy,
            'category_name' => $this->categoryName,
            'detail_url' => $this->id ? route('admin.dharma-voice.detail', $this->id) : null,
            'category_url' => $this->categoryId ? route('admin.dharma-voice-category.detail', $this->categoryId) : null,
            'delete_url' => $this->id ? route('admin.dharma-voice.delete', $this->id) : null,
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
