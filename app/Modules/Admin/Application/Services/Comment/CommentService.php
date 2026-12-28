<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Comment;

use App\Helpers\DateTimeHelper;
use App\Models\Comment;
use App\Models\User;
use App\Modules\Admin\Application\Contracts\Repositories\CommentRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use App\Modules\Admin\Domain\Enums\CommentTargetType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommentService extends BaseService
{
    public function __construct(
        protected CommentRepositoryInterface $repository,
    ) {}

    /**
     * @return array<int, CommentEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(CommentEntity $entity): CommentEntity
    {
        return $this->transaction(fn (): CommentEntity => $this->repository->create($entity));
    }

    public function findById(int $id): CommentEntity
    {
        return $this->repository->findById($id);
    }

    public function update(CommentEntity $entity): CommentEntity
    {
        return $this->transaction(fn (): CommentEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, perPage: int}  $filters
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function paginateAndFormat(array $filters, callable $applySearch): LengthAwarePaginator
    {
        $query = Comment::query()->with(['user:id,username', 'approver:id,username']);

        $applySearch($query, $filters['search'], ['content', 'commentable_type', 'spam_reason', 'slug']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderByDesc('id');

        return $query->paginate($filters['perPage'])
            ->through(fn (Comment $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, approved: int, pending: int, spam: int, deleted: int}
     */
    public function stats(): array
    {
        $counts = Comment::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_approved = true AND is_spam = false THEN 1 ELSE 0 END) as approved_count, SUM(CASE WHEN is_spam = true THEN 1 ELSE 0 END) as spam_count')
            ->first();

        $total = (int) ($counts?->total ?? 0);
        $approved = (int) ($counts?->approved_count ?? 0);
        $spam = (int) ($counts?->spam_count ?? 0);
        $deleted = (int) Comment::onlyTrashed()->count();

        return [
            'total' => $total,
            'approved' => $approved,
            'pending' => max(0, $total - $approved - $spam),
            'spam' => $spam,
            'deleted' => $deleted,
        ];
    }

    public function findRecord(int $id, bool $withRelations = false): ?Comment
    {
        /** @var Builder<Comment> $query */
        $query = Comment::query();

        if ($withRelations) {
            $query->with([
                'user:id,username',
                'approver:id,username',
                'parent.user:id,username',
                'replies' => static fn ($q) => $q->with('user:id,username')->orderBy('created_at')->orderBy('id'),
            ]);
        }

        return $query->whereKey($id)->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function storeRecord(array $data, ?int $adminId): Comment
    {
        return DB::transaction(static function () use ($data, $adminId): Comment {
            $record = new Comment($data);
            $record->slug = 'comment-'.Str::lower(Str::random(12));
            $record->user_id = $data['user_id'] ?? $adminId;
            $isApproved = (bool) ($data['is_approved'] ?? false) && ! (bool) ($data['is_spam'] ?? false);
            $record->is_approved = $isApproved;
            $record->approved_by = $isApproved ? $adminId : null;
            $record->approved_at = $isApproved ? now() : null;
            $record->created_by = $adminId;
            $record->updated_by = $adminId;
            $record->save();

            return $record;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateRecord(Comment $record, array $data, ?int $adminId): bool
    {
        if (! isset($data['user_id'])) {
            unset($data['user_id']);
        }

        $wasApproved = (bool) $record->is_approved;
        $record->fill($data);

        if ((bool) $record->is_spam) {
            $record->is_approved = false;
            $record->approved_by = null;
            $record->approved_at = null;
        } elseif (! $wasApproved && (bool) $record->is_approved) {
            $record->approved_by = $adminId;
            $record->approved_at = now();
        }

        if (! $record->isDirty()) {
            return false;
        }

        DB::transaction(static function () use ($record, $adminId): void {
            $record->updated_by = $adminId;
            $record->save();
        });

        return true;
    }

    public function replyToComment(Comment $parentComment, string $content, ?int $adminId): Comment
    {
        return DB::transaction(static function () use ($parentComment, $content, $adminId): Comment {
            $reply = new Comment([
                'commentable_type' => $parentComment->commentable_type,
                'commentable_id' => $parentComment->commentable_id,
                'parent_id' => $parentComment->id,
                'user_id' => $adminId,
                'content' => trim(strip_tags($content)),
                'is_approved' => true,
                'is_pinned' => false,
                'is_spam' => false,
                'approved_by' => $adminId,
                'approved_at' => now(),
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ]);
            $reply->slug = 'comment-'.Str::lower(Str::random(12));
            $reply->save();

            return $reply;
        });
    }

    public function deleteRecord(Comment $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        $users = User::query()
            ->where('is_active', true)
            ->orderBy('username')
            ->limit(200)
            ->get(['id', 'username', 'email'])
            ->map(static fn (object $u): array => [
                'value' => (string) $u->id,
                'label' => $u->email ? "{$u->username} ({$u->email})" : (string) $u->username,
            ])
            ->values()
            ->all();

        return [
            'userOptions' => $users,
            'targetTypeOptions' => CommentTargetType::toSelectOptions(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(Comment $record): array
    {
        $targetKey = (string) $record->commentable_type;

        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'commentable_type' => $targetKey,
            'commentable_type_label' => CommentTargetType::tryFrom($targetKey)?->label() ?? $targetKey,
            'commentable_id' => $record->commentable_id !== null ? (int) $record->commentable_id : null,
            'parent_id' => $record->parent_id !== null ? (string) $record->parent_id : null,
            'user_id' => $record->user_id !== null ? (string) $record->user_id : null,
            'user_name' => $record->user?->username,
            'content' => $record->content,
            'is_approved' => (bool) $record->is_approved,
            'is_pinned' => (bool) $record->is_pinned,
            'is_spam' => (bool) $record->is_spam,
            'spam_reason' => $record->spam_reason,
            'like_count' => (int) ($record->like_count ?? 0),
            'approved_at' => DateTimeHelper::formatNullableDateTime($record->approved_at),
            'approved_by_name' => $record->approver?->username,
            'parent_content' => $record->relationLoaded('parent') ? $record->parent?->content : null,
            'parent_user_name' => $record->relationLoaded('parent') ? $record->parent?->user?->username : null,
            'replies' => $record->relationLoaded('replies')
                ? $record->replies->map(static fn (Comment $reply): array => [
                    'id' => (int) $reply->id,
                    'user_name' => $reply->user?->username,
                    'content' => $reply->content,
                    'is_approved' => (bool) $reply->is_approved,
                    'created_at' => DateTimeHelper::formatNullableDateTime($reply->created_at),
                    'urls' => [
                        'show' => route('admin.comments.show', ['id' => $reply->id]),
                        'deleteConfirmation' => route('admin.comments.confirmDelete', ['id' => $reply->id]),
                    ],
                ])->values()->all()
                : [],
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.comments.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.comments.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
