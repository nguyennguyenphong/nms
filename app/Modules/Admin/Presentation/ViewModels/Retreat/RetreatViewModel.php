<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Retreat;

use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use App\Modules\Admin\Domain\Enums\RetreatStatus;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

/**
 * Presentation ViewModel for Retreat.
 */
class RetreatViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $retreatCategoryId,
        public readonly string $retreatName,
        public readonly string $slug,
        public readonly ?string $description,
        public readonly string $content,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly ?int $maxParticipants,
        public readonly int $currentParticipants,
        public readonly float $feeAmount,
        public readonly string $status,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?string $avatar,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly int $version = 1,
        public readonly ?string $deletedAt = null,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly ?string $createdName = null,
        public readonly ?string $updatedName = null,
        public readonly ?string $categoryName = null,
        public readonly ?int $categoryId = null,
    ) {}

    public static function fromEntity(RetreatEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            retreatCategoryId: $entity->getRetreatCategoryId(),
            retreatName: $entity->getRetreatName(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            startTime: $entity->getStartTime()?->toDateTimeString() ?? '',
            endTime: $entity->getEndTime()?->toDateTimeString() ?? '',
            maxParticipants: $entity->getMaxParticipants(),
            currentParticipants: $entity->getCurrentParticipants(),
            feeAmount: $entity->getFeeAmount(),
            status: $entity->getStatus(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            avatar: $entity->getAvatar(),
            version: method_exists($entity, 'getVersion') ? $entity->getVersion() : 1,
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            categoryName: method_exists($entity, 'getCategoryName') ? $entity->getCategoryName() : null,
            categoryId: $entity->getRetreatCategoryId(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $statusEnum = RetreatStatus::tryFrom($this->status) ?? RetreatStatus::DRAFT;

        return [
            'id' => $this->id,
            'retreat_category_id' => $this->retreatCategoryId,
            'retreat_name' => $this->retreatName,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'start_time_formatted' => self::formatNullableDatetime($this->startTime),
            'end_time_formatted' => self::formatNullableDatetime($this->endTime),
            'max_participants' => $this->maxParticipants,
            'current_participants' => $this->currentParticipants,
            'fee_amount' => $this->feeAmount,
            'status' => $this->status,
            'status_label' => $statusEnum->label(),
            'status_badge' => $statusEnum->badge(),
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'avatar' => $this->avatar,
            'version' => $this->version,
            'created_name' => $this->createdName ?? '-',
            'updated_name' => $this->updatedName ?? '-',
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_at_formatted' => self::formatNullableDatetime($this->createdAt),
            'updated_at_formatted' => self::formatNullableDatetime($this->updatedAt),
            'category_name' => $this->categoryName,
            'category_id' => $this->categoryId,
            'detail_url' => $this->id ? route('admin.retreat.detail', $this->id) : null,
            'category_url' => $this->categoryId ? route('admin.retreat-category.detail', $this->categoryId) : null,
            'delete_confirmation_url' => $this->id ? route('admin.retreat.confirmDelete', $this->id) : null,
            'delete_url' => $this->id ? route('admin.retreat.delete', $this->id) : null,
        ];
    }
}
