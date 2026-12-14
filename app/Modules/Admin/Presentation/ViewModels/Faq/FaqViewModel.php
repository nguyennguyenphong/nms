<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Faq;

use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class FaqViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $category,
        public readonly string $question,
        public readonly string $answer,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(FaqEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            category: $entity->getCategory(),
            question: $entity->getQuestion(),
            answer: $entity->getAnswer(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'question' => $this->question,
            'answer' => $this->answer,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
