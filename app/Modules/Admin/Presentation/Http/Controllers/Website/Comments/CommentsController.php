<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Comments;

use App\Helpers\DateTimeHelper;
use App\Models\Comment;
use App\Models\User;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\Comments\CommentRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CommentsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'commentableType' => 'commentable_type',
        'isApproved' => 'is_approved',
        'isSpam' => 'is_spam',
        'likeCount' => 'like_count',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = Comment::query()->with(['user:id,username', 'approver:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['content', 'commentable_type', 'spam_reason']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (Comment $item): array => $this->formatRecord($item));

        $counts = Comment::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_approved = true THEN 1 ELSE 0 END) as approved_count, SUM(CASE WHEN is_spam = true THEN 1 ELSE 0 END) as spam_count')
            ->first();

        return Inertia::render('admin/comments/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'approved' => (int) ($counts?->approved_count ?? 0),
                'spam' => (int) ($counts?->spam_count ?? 0),
            ],
            'urls' => [
                'index' => route('admin.comments.index'),
                'create' => route('admin.comments.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/comments/create', [
            'userOptions' => $this->getUserOptions(),
            'urls' => [
                'index' => route('admin.comments.index'),
                'store' => route('admin.comments.store'),
            ],
        ]);
    }

    public function store(CommentRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(static function () use ($data, $adminId): Comment {
                $record = new Comment($data);
                $record->slug = Str::random(12);
                $record->user_id = $data['user_id'] ?? $adminId;
                $record->approved_by = $data['is_approved'] ? $adminId : null;
                $record->approved_at = $data['is_approved'] ? now() : null;
                $record->created_by = $adminId;
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            return $this->redirectShowWithFlash('admin.comments.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create comment', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = Comment::query()->with(['user:id,username', 'approver:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/comments/show', [
            'item' => $this->formatRecord($record),
            'userOptions' => $this->getUserOptions(),
            'urls' => [
                'index' => route('admin.comments.index'),
                'update' => route('admin.comments.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.comments.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = Comment::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/comments/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.comments.index'),
                'show' => route('admin.comments.show', ['id' => $id]),
                'delete' => route('admin.comments.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(CommentRequest $request, int $id): RedirectResponse
    {
        try {
            $record = Comment::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
            }

            $data = $request->validated();
            $wasApproved = (bool) $record->is_approved;
            $record->fill($data);
            if (! $wasApproved && (bool) $data['is_approved']) {
                $record->approved_by = Auth::guard('admin')->id();
                $record->approved_at = now();
            }

            $flashType = 'info';
            $flashMessage = trans('admin.messages.noChanges');
            if ($record->isDirty()) {
                DB::transaction(static function () use ($record): void {
                    $record->updated_by = Auth::guard('admin')->id();
                    $record->save();
                });
                $flashType = 'success';
                $flashMessage = trans('admin.messages.updated');
            }

            return $this->redirectShowWithFlash('admin.comments.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update comment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = Comment::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.comments.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete comment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function getUserOptions(): array
    {
        return User::query()
            ->orderBy('username')
            ->limit(100)
            ->get(['id', 'username'])
            ->map(static fn (User $u): array => ['value' => (string) $u->id, 'label' => $u->username])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(Comment $record): array
    {
        return [
            'id' => (int) $record->id,
            'commentable_type' => $record->commentable_type,
            'commentable_id' => (int) $record->commentable_id,
            'user_id' => $record->user_id ? (string) $record->user_id : null,
            'user_name' => $record->user?->username,
            'content' => $record->content,
            'is_approved' => (bool) $record->is_approved,
            'is_pinned' => (bool) $record->is_pinned,
            'is_spam' => (bool) $record->is_spam,
            'spam_reason' => $record->spam_reason,
            'like_count' => (int) $record->like_count,
            'approved_at' => DateTimeHelper::formatNullableDateTime($record->approved_at),
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.comments.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.comments.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
