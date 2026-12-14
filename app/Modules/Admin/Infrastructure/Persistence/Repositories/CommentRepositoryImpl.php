<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Comment as CommentModel;
use App\Modules\Admin\Application\Contracts\Repositories\CommentRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class CommentRepositoryImpl extends BaseRepository implements CommentRepositoryInterface
{
    protected CommentModel $model;

    public function __construct(CommentModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, CommentEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, CommentModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (CommentModel $model): CommentEntity => $this->mapToEntity($model))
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

    private function mapToEntity(CommentModel $model): CommentEntity
    {
        return new CommentEntity(
            id: $model->id,
            commentable_type: $model->commentable_type,
            commentable_id: $model->commentable_id,
            user_id: $model->user_id,
            parent_id: $model->parent_id,
            content: $model->content,
            is_approved: $model->is_approved,
            approved_by: $model->approved_by,
            approved_at: $this->parseCarbon($model->approved_at),
            is_pinned: $model->is_pinned,
            is_spam: $model->is_spam,
            spam_reason: $model->spam_reason,
            like_count: $model->like_count,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
