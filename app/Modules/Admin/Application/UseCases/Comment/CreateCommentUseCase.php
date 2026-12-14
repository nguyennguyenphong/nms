<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use Carbon\Carbon;

class CreateCommentUseCase extends BaseUseCase
{
    public function __construct(protected CommentService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): CommentEntity
    {
        $authId = $this->resolveAuthId();

        $entity = CommentEntity::create(
            commentableType: isset($data['commentable_type']) ? (string) $data['commentable_type'] : null,
            commentableId: isset($data['commentable_id']) ? (int) $data['commentable_id'] : null,
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            isApproved: isset($data['is_approved']) ? (bool) $data['is_approved'] : null,
            approvedBy: isset($data['approved_by']) ? (int) $data['approved_by'] : null,
            approvedAt: isset($data['approved_at']) ? ($data['approved_at'] instanceof Carbon ? $data['approved_at'] : Carbon::parse((string) $data['approved_at'])) : null,
            isPinned: isset($data['is_pinned']) ? (bool) $data['is_pinned'] : null,
            isSpam: isset($data['is_spam']) ? (bool) $data['is_spam'] : null,
            spamReason: isset($data['spam_reason']) ? (string) $data['spam_reason'] : null,
            likeCount: isset($data['like_count']) ? (int) $data['like_count'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
