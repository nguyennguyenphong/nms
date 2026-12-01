<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Comment as CommentModel;
use App\Modules\Admin\Application\Contracts\Repositories\CommentRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class CommentRepositoryImpl implements CommentRepositoryInterface
{
    protected CommentModel $model;

    public function __construct(CommentModel $model)
    {
        $this->model = $model;
    }

    /** @return CommentEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, CommentModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (CommentModel $model): CommentEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(CommentEntity $entity): CommentEntity
    {
        $model = $this->model->create([
            'commentable_type' => $entity->getCommentableType(),
            'commentable_id' => $entity->getCommentableId(),
            'user_id' => $entity->getUserId(),
            'parent_id' => $entity->getParentId(),
            'content' => $entity->getContent(),
            'is_approved' => $entity->getIsApproved(),
            'approved_by' => $entity->getApprovedBy(),
            'approved_at' => $entity->getApprovedAt()?->toDateString(),
            'is_pinned' => $entity->getIsPinned(),
            'is_spam' => $entity->getIsSpam(),
            'spam_reason' => $entity->getSpamReason(),
            'like_count' => $entity->getLikeCount(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): CommentEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Comment not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(CommentEntity $entity): CommentEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'commentable_type' => $entity->getCommentableType(),
            'commentable_id' => $entity->getCommentableId(),
            'user_id' => $entity->getUserId(),
            'parent_id' => $entity->getParentId(),
            'content' => $entity->getContent(),
            'is_approved' => $entity->getIsApproved(),
            'approved_by' => $entity->getApprovedBy(),
            'approved_at' => $entity->getApprovedAt()?->toDateString(),
            'is_pinned' => $entity->getIsPinned(),
            'is_spam' => $entity->getIsSpam(),
            'spam_reason' => $entity->getSpamReason(),
            'like_count' => $entity->getLikeCount(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Comment with identifier not found');
        }

        return true;
    }

    private function mapToEntity(CommentModel $m): CommentEntity
    {
        return new CommentEntity(
            id: $m->id,
            commentable_type: $m->commentable_type,
            commentable_id: $m->commentable_id,
            user_id: $m->user_id,
            parent_id: $m->parent_id,
            content: $m->content,
            is_approved: $m->is_approved,
            approved_by: $m->approved_by,
            approved_at: $m->approved_at ? Carbon::parse($m->approved_at) : null,
            is_pinned: $m->is_pinned,
            is_spam: $m->is_spam,
            spam_reason: $m->spam_reason,
            like_count: $m->like_count,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
