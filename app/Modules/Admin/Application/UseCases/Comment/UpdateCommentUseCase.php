<?php

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use Illuminate\Support\Facades\Auth;

class UpdateCommentUseCase
{
    protected CommentService $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): CommentEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = CommentEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            commentable_type: isset($data['commentable_type']) ? $data['commentable_type'] : $existing->getCommentableType(),
            commentable_id: isset($data['commentable_id']) ? $data['commentable_id'] : $existing->getCommentableId(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            parent_id: isset($data['parent_id']) ? $data['parent_id'] : $existing->getParentId(),
            content: isset($data['content']) ? $data['content'] : $existing->getContent(),
            is_approved: isset($data['is_approved']) ? $data['is_approved'] : $existing->getIsApproved(),
            approved_by: isset($data['approved_by']) ? $data['approved_by'] : $existing->getApprovedBy(),
            approved_at: isset($data['approved_at']) ? $data['approved_at'] : $existing->getApprovedAt(),
            is_pinned: isset($data['is_pinned']) ? $data['is_pinned'] : $existing->getIsPinned(),
            is_spam: isset($data['is_spam']) ? $data['is_spam'] : $existing->getIsSpam(),
            spam_reason: isset($data['spam_reason']) ? $data['spam_reason'] : $existing->getSpamReason(),
            like_count: isset($data['like_count']) ? $data['like_count'] : $existing->getLikeCount(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
