<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Comments;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\Comments\CommentRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class CommentsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'content' => 'content',
        'commentableType' => 'commentable_type',
        'commentable_type' => 'commentable_type',
        'isApproved' => 'is_approved',
        'is_approved' => 'is_approved',
        'isPinned' => 'is_pinned',
        'is_pinned' => 'is_pinned',
        'isSpam' => 'is_spam',
        'is_spam' => 'is_spam',
        'likeCount' => 'like_count',
        'like_count' => 'like_count',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly CommentService $service,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);

        $items = $this->service->paginateAndFormat(
            $filters,
            fn ($query, $search, $columns) => $this->applyLikeSearch($query, $search, $columns),
        );

        $isInertiaRequest = $request->header('X-Inertia') === 'true';
        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json([
                'data' => $items->items(),
                'total' => $items->total(),
                'current_page' => $items->currentPage(),
                'per_page' => $items->perPage(),
                'stats' => $this->service->stats(),
            ]);
        }

        return Inertia::render('admin/comments/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => Inertia::defer(fn (): array => $this->service->stats()),
            'urls' => [
                'index' => route('admin.comments.index'),
            ],
        ]);
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findRecord($id, true);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/comments/show', [
            'item' => $this->service->formatRecord($record),
            ...$this->service->formOptions(),
            'urls' => [
                'index' => route('admin.comments.index'),
                'update' => route('admin.comments.update', ['id' => $id]),
                'reply' => route('admin.comments.reply', ['id' => $id]),
                'deleteConfirmation' => route('admin.comments.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function reply(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'reply_content' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        try {
            $parentComment = $this->service->findRecord($id);
            if ($parentComment === null) {
                return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
            }

            $adminId = Auth::guard('admin')->id();
            $this->service->replyToComment(
                $parentComment,
                (string) $validated['reply_content'],
                is_numeric($adminId) ? (int) $adminId : null,
            );

            return $this->redirectShowWithFlash('admin.comments.show', $id, 'success', trans('admin.comments.replySent'));
        } catch (\Throwable $e) {
            Log::error('Failed to reply to comment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findRecord($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/comments/delete', [
            'item' => $this->service->formatRecord($record),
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
            $record = $this->service->findRecord($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
            }

            $adminId = Auth::guard('admin')->id();
            $changed = $this->service->updateRecord(
                $record,
                $request->validated(),
                is_numeric($adminId) ? (int) $adminId : null,
            );

            return $this->redirectShowWithFlash(
                'admin.comments.show',
                $id,
                $changed ? 'success' : 'info',
                $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges'),
            );
        } catch (\Throwable $e) {
            Log::error('Failed to update comment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findRecord($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.comments.index', 'error', trans('admin.messages.notFound'));
            }

            $adminId = Auth::guard('admin')->id();
            $this->service->deleteRecord($record, is_numeric($adminId) ? (int) $adminId : null);

            return $this->redirectIndexWithFlash('admin.comments.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete comment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
