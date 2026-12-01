<?php

namespace App\Modules\Admin\Presentation\ViewModels\Comment;

class CommentViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $commentable_type,
        public readonly ?int $commentable_id,
        public readonly ?int $user_id,
        public readonly ?int $parent_id,
        public readonly ?string $content,
        public readonly ?int $is_approved,
        public readonly ?int $approved_by,
        public readonly ?string $approved_at,
        public readonly ?int $is_pinned,
        public readonly ?int $is_spam,
        public readonly ?string $spam_reason,
        public readonly ?int $like_count,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            commentable_type: $entity->getCommentableType(),
            commentable_id: $entity->getCommentableId(),
            user_id: $entity->getUserId(),
            parent_id: $entity->getParentId(),
            content: $entity->getContent(),
            is_approved: $entity->getIsApproved(),
            approved_by: $entity->getApprovedBy(),
            approved_at: $entity->getApprovedAt()?->toDateTimeString(),
            is_pinned: $entity->getIsPinned(),
            is_spam: $entity->getIsSpam(),
            spam_reason: $entity->getSpamReason(),
            like_count: $entity->getLikeCount(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}
