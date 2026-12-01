<?php

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateCommentUseCase
{
    protected CommentService $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): CommentEntity
    {
        $entity = CommentEntity::create(
            code: (string) Str::uuid7(),
            commentable_type: isset($data['commentable_type']) ? $data['commentable_type'] : null,
            commentable_id: isset($data['commentable_id']) ? $data['commentable_id'] : null,
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            parent_id: isset($data['parent_id']) ? $data['parent_id'] : null,
            content: isset($data['content']) ? $data['content'] : null,
            is_approved: isset($data['is_approved']) ? $data['is_approved'] : null,
            approved_by: isset($data['approved_by']) ? $data['approved_by'] : null,
            approved_at: isset($data['approved_at']) ? $data['approved_at'] : null,
            is_pinned: isset($data['is_pinned']) ? $data['is_pinned'] : null,
            is_spam: isset($data['is_spam']) ? $data['is_spam'] : null,
            spam_reason: isset($data['spam_reason']) ? $data['spam_reason'] : null,
            like_count: isset($data['like_count']) ? $data['like_count'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
