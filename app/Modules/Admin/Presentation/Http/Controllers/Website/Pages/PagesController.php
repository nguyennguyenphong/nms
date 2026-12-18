<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Pages;

use App\Helpers\DateTimeHelper;
use App\Models\Page;
use App\Modules\Admin\Presentation\Http\Requests\Pages\PageRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class PagesController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const SORT_COLUMN_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'version' => 'version',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'isSystem' => 'is_system',
        'is_system' => 'is_system',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);

        $query = Page::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applyIndexFilters($query, $filters);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $pages = $query->paginate($filters['per_page'])
            ->through(fn (Page $page): array => $this->formatPage($page));

        $counts = Page::query()
            ->selectRaw(
                'COUNT(*) as total, '
                .'SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count, '
                .'SUM(CASE WHEN is_system = true THEN 1 ELSE 0 END) as system_count, '
                .'SUM(CASE WHEN is_system = false THEN 1 ELSE 0 END) as custom_count'
            )
            ->first();

        return Inertia::render('admin/pages/index', [
            'pages' => $pages,
            'filters' => [
                'search' => $filters['search'],
                'status' => $filters['status'],
                'systemType' => $filters['systemType'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalPages' => (int) ($counts?->total ?? 0),
            'activePages' => (int) ($counts?->active_count ?? 0),
            'systemPages' => (int) ($counts?->system_count ?? 0),
            'customPages' => (int) ($counts?->custom_count ?? 0),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'index' => route('admin.pages.index'),
                'create' => route('admin.pages.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/pages/create', [
            'urls' => [
                'index' => route('admin.pages.index'),
                'store' => route('admin.pages.store'),
            ],
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $page = DB::transaction(function () use ($data, $adminId): Page {
                $trashed = Page::withTrashed()
                    ->where('slug', $data['slug'])
                    ->whereNotNull('deleted_at')
                    ->first();

                $model = $trashed ?? new Page;
                if ($trashed !== null) {
                    $trashed->restore();
                } else {
                    $model->created_by = $adminId;
                }

                $this->fillPageAttributes($model, $data);
                $model->updated_by = $adminId;
                $model->save();

                return $model;
            });

            $this->clearPageCache($page->slug);

            return $this->redirectShowWithFlash($page->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $exception) {
            Log::error('Failed to create static page', ['exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $page = Page::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();

        if ($page === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/pages/show', [
            'item' => $this->formatPage($page),
            'urls' => [
                'index' => route('admin.pages.index'),
                'update' => route('admin.pages.update', ['id' => $id]),
                'deleteConfirmation' => $page->is_system
                    ? null
                    : route('admin.pages.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $page = Page::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();

        $guardResponse = $this->guardDeletePreconditions($page);
        if ($guardResponse !== null) {
            return $guardResponse;
        }

        /** @var Page $page */
        return Inertia::render('admin/pages/delete', [
            'item' => $this->formatPage($page),
            'urls' => [
                'index' => route('admin.pages.index'),
                'show' => route('admin.pages.show', ['id' => $id]),
                'delete' => route('admin.pages.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(PageRequest $request, int $id): RedirectResponse
    {
        try {
            $page = Page::query()->whereKey($id)->first();
            $data = $request->validated();

            $guardResponse = $this->guardUpdatePreconditions($page, $data['slug']);
            if ($guardResponse !== null) {
                return $guardResponse;
            }

            /** @var Page $page */
            $previousSlug = $page->slug;
            $this->fillPageAttributes($page, $data);

            $response = $this->redirectShowWithFlash($id, 'info', trans('admin.messages.noChanges'));
            if ($page->isDirty()) {
                DB::transaction(function () use ($page): void {
                    $page->updated_by = Auth::guard('admin')->id();
                    $page->save();
                });

                $this->clearPageCache($previousSlug);
                $this->clearPageCache($page->slug);
                $response = $this->redirectShowWithFlash($id, 'success', trans('admin.messages.updated'));
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to update static page', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $page = Page::query()->whereKey($id)->first();
            $guardResponse = $this->guardDeletePreconditions($page);
            if ($guardResponse !== null) {
                return $guardResponse;
            }

            /** @var Page $page */
            $slug = $page->slug;
            DB::transaction(function () use ($page): void {
                $page->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $page->delete();
            });

            $this->clearPageCache($slug);

            return redirect()
                ->route('admin.pages.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to delete static page', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  Builder<Page>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyIndexFilters(Builder $query, array $filters): void
    {
        if ($filters['search'] !== null) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $filters['search']);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(static function (Builder $subQuery) use ($likePattern): void {
                $subQuery->whereRaw('LOWER(title) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(slug) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(COALESCE(version, \'\')) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(COALESCE(meta_title, \'\')) like ?', [$likePattern]);
            });
        }

        if ($filters['status'] === 'active') {
            $query->where('is_active', true);
        } elseif ($filters['status'] === 'inactive') {
            $query->where('is_active', false);
        }

        if ($filters['systemType'] === 'system') {
            $query->where('is_system', true);
        } elseif ($filters['systemType'] === 'custom') {
            $query->where('is_system', false);
        }
    }

    private function guardUpdatePreconditions(?Page $page, string $slug): ?RedirectResponse
    {
        if ($page === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        $trashedConflict = Page::withTrashed()
            ->where('slug', $slug)
            ->where('id', '!=', $page->id)
            ->whereNotNull('deleted_at')
            ->exists();

        if ($trashedConflict) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['slug' => trans('admin.validation.unique')]);
        }

        return null;
    }

    private function guardDeletePreconditions(?Page $page): ?RedirectResponse
    {
        if ($page === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        if ((bool) $page->is_system) {
            return $this->redirectIndexWithError(trans('admin.pages.cannotDeleteSystem'));
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fillPageAttributes(Page $page, array $data): void
    {
        $page->title = $data['title'];
        if (! (bool) $page->is_system) {
            $page->slug = $data['slug'];
            $page->is_system = (bool) $data['is_system'];
        }
        $page->version = $data['version'] ?? null;
        $page->content = $data['content'];
        $page->meta_title = $data['meta_title'] ?? null;
        $page->meta_description = $data['meta_description'] ?? null;
        $page->is_active = (bool) $data['is_active'];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPage(Page $page): array
    {
        return [
            'id' => (int) $page->id,
            'title' => $page->title,
            'slug' => $page->slug,
            'version' => $page->version,
            'content' => $page->content,
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'is_active' => (bool) $page->is_active,
            'is_system' => (bool) $page->is_system,
            'created_at' => DateTimeHelper::formatNullableDateTime($page->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($page->updated_at),
            'created_by_name' => $page->creator?->username,
            'updated_by_name' => $page->updater?->username,
            'urls' => [
                'show' => route('admin.pages.show', ['id' => $page->id]),
                'deleteConfirmation' => $page->is_system
                    ? null
                    : route('admin.pages.confirmDelete', ['id' => $page->id]),
            ],
        ];
    }

    private function clearPageCache(string $slug): void
    {
        Cache::forget('pages:public:all');
        Cache::forget("pages:slug:{$slug}");
    }

    /**
     * @return array{
     *     search: ?string,
     *     status: ?string,
     *     systemType: ?string,
     *     sortBy: string,
     *     sortDir: string,
     *     perPage: int,
     *     sort_by: string,
     *     sort_dir: string,
     *     per_page: int,
     *     page: int
     * }
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';

        $rawStatus = $request->query('status');
        $rawSystemType = $request->query('systemType');

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $sortByKey = is_string($requestedSortBy) && array_key_exists($requestedSortBy, self::SORT_COLUMN_MAP)
            ? $requestedSortBy
            : 'updatedAt';

        $requestedSortDir = strtolower((string) $request->query('sortDir', $request->query('sort_dir', 'desc')));
        $sortDir = in_array($requestedSortDir, ['asc', 'desc'], true) ? $requestedSortDir : 'desc';

        $requestedPerPage = (int) $request->query('perPage', $request->query('per_page', self::PER_PAGE_OPTIONS[0]));
        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true) ? $requestedPerPage : self::PER_PAGE_OPTIONS[0];

        return [
            'search' => $trimmedSearch !== '' ? $trimmedSearch : null,
            'status' => in_array($rawStatus, ['active', 'inactive'], true) ? $rawStatus : null,
            'systemType' => in_array($rawSystemType, ['system', 'custom'], true) ? $rawSystemType : null,
            'sortBy' => $sortByKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => self::SORT_COLUMN_MAP[$sortByKey],
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => max(1, (int) $request->query('page', 1)),
        ];
    }

    private function redirectShowWithFlash(int $id, string $type, string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.pages.show', ['id' => $id])
            ->with([
                'type' => $type,
                'message' => $message,
            ]);
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.pages.index')
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    private function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }
}
