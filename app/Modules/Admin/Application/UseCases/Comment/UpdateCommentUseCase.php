<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use Carbon\Carbon;

class UpdateCommentUseCase extends BaseUseCase
{
    public function __construct(protected CommentService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): CommentEntity
    {
        $existing = $this->service->findById($id);
        $entity = CommentEntity::update(
            id: $existing->getId(),
            commentableType: isset($data['commentable_type']) ? (string) $data['commentable_type'] : $existing->getCommentableType(),
            commentableId: isset($data['commentable_id']) ? (int) $data['commentable_id'] : $existing->getCommentableId(),
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : $existing->getParentId(),
            content: isset($data['content']) ? (string) $data['content'] : $existing->getContent(),
            isApproved: isset($data['is_approved']) ? (bool) $data['is_approved'] : $existing->getIsApproved(),
            approvedBy: isset($data['approved_by']) ? (int) $data['approved_by'] : $existing->getApprovedBy(),
            approvedAt: isset($data['approved_at']) ? ($data['approved_at'] instanceof Carbon ? $data['approved_at'] : Carbon::parse((string) $data['approved_at'])) : $existing->getApprovedAt(),
            isPinned: isset($data['is_pinned']) ? (bool) $data['is_pinned'] : $existing->getIsPinned(),
            isSpam: isset($data['is_spam']) ? (bool) $data['is_spam'] : $existing->getIsSpam(),
            spamReason: isset($data['spam_reason']) ? (string) $data['spam_reason'] : $existing->getSpamReason(),
            likeCount: isset($data['like_count']) ? (int) $data['like_count'] : $existing->getLikeCount(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
