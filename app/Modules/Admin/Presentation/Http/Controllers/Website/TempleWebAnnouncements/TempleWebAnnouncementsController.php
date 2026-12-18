<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleWebAnnouncements;

use App\Helpers\DateTimeHelper;
use App\Models\TempleWebAnnouncement;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleWebAnnouncements\TempleWebAnnouncementRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleWebAnnouncementsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'title' => 'title',
        'priority' => 'priority',
        'status' => 'status',
        'isPinned' => 'is_pinned',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = TempleWebAnnouncement::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['title', 'slug', 'summary', 'priority', 'status']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (TempleWebAnnouncement $item): array => $this->formatRecord($item));

        $counts = TempleWebAnnouncement::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_count, SUM(CASE WHEN is_pinned = true THEN 1 ELSE 0 END) as pinned_count")
            ->first();

        return Inertia::render('admin/temple-web-announcements/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'published' => (int) ($counts?->published_count ?? 0),
                'pinned' => (int) ($counts?->pinned_count ?? 0),
            ],
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'create' => route('admin.temple-web-announcements.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-web-announcements/create', [
            'priorityOptions' => $this->mapOptions(TempleWebAnnouncementRequest::VALID_PRIORITIES),
            'statusOptions' => $this->mapOptions(TempleWebAnnouncementRequest::VALID_STATUSES),
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'store' => route('admin.temple-web-announcements.store'),
            ],
        ]);
    }

    public function store(TempleWebAnnouncementRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): TempleWebAnnouncement {
                $trashed = TempleWebAnnouncement::withTrashed()->where('slug', $data['slug'])->whereNotNull('deleted_at')->first();
                $record = $trashed ?? new TempleWebAnnouncement;
                if ($trashed !== null) {
                    $trashed->restore();
                } else {
                    $record->created_by = $adminId;
                }
                $record->fill($data);
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            return $this->redirectShowWithFlash('admin.temple-web-announcements.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create announcement', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = TempleWebAnnouncement::query()->with(['creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-web-announcements/show', [
            'item' => $this->formatRecord($record),
            'priorityOptions' => $this->mapOptions(TempleWebAnnouncementRequest::VALID_PRIORITIES),
            'statusOptions' => $this->mapOptions(TempleWebAnnouncementRequest::VALID_STATUSES),
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'update' => route('admin.temple-web-announcements.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-web-announcements.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = TempleWebAnnouncement::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-web-announcements/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'show' => route('admin.temple-web-announcements.show', ['id' => $id]),
                'delete' => route('admin.temple-web-announcements.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleWebAnnouncementRequest $request, int $id): RedirectResponse
    {
        try {
            $record = TempleWebAnnouncement::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
            }

            $record->fill($request->validated());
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

            return $this->redirectShowWithFlash('admin.temple-web-announcements.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update announcement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = TempleWebAnnouncement::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete announcement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  array<int, string>  $vals
     * @return list<array{value: string, label: string}>
     */
    private function mapOptions(array $vals): array
    {
        return array_map(static fn (string $v): array => ['value' => $v, 'label' => ucfirst($v)], $vals);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(TempleWebAnnouncement $record): array
    {
        return [
            'id' => (int) $record->id,
            'title' => $record->title,
            'slug' => $record->slug,
            'summary' => $record->summary,
            'content' => $record->content,
            'priority' => $record->priority,
            'is_pinned' => (bool) $record->is_pinned,
            'view_count' => (int) $record->view_count,
            'status' => $record->status,
            'publish_start' => $record->publish_start?->format('Y-m-d H:i:s'),
            'publish_end' => $record->publish_end?->format('Y-m-d H:i:s'),
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.temple-web-announcements.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-web-announcements.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
