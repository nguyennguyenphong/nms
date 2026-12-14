<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Comment;

use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class CommentViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $commentableType,
        public readonly int $commentableId,
        public readonly int $userId,
        public readonly ?int $parentId,
        public readonly string $content,
        public readonly bool $isApproved,
        public readonly ?int $approvedBy,
        public readonly ?string $approvedAt,
        public readonly bool $isPinned,
        public readonly bool $isSpam,
        public readonly ?string $spamReason,
        public readonly int $likeCount,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(CommentEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            commentableType: $entity->getCommentableType(),
            commentableId: $entity->getCommentableId(),
            userId: $entity->getUserId(),
            parentId: $entity->getParentId(),
            content: $entity->getContent(),
            isApproved: $entity->getIsApproved(),
            approvedBy: $entity->getApprovedBy(),
            approvedAt: $entity->getApprovedAt()?->toDateTimeString(),
            isPinned: $entity->getIsPinned(),
            isSpam: $entity->getIsSpam(),
            spamReason: $entity->getSpamReason(),
            likeCount: $entity->getLikeCount(),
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
            'commentable_type' => $this->commentableType,
            'commentable_id' => $this->commentableId,
            'user_id' => $this->userId,
            'parent_id' => $this->parentId,
            'content' => $this->content,
            'is_approved' => $this->isApproved,
            'approved_by' => $this->approvedBy,
            'approved_at' => $this->approvedAt,
            'is_pinned' => $this->isPinned,
            'is_spam' => $this->isSpam,
            'spam_reason' => $this->spamReason,
            'like_count' => $this->likeCount,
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
