<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleTags;

use App\Helpers\DateTimeHelper;
use App\Models\TempleTag;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleTags\TempleTagRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleTagsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'name' => 'name',
        'slug' => 'slug',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = TempleTag::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['name', 'slug']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (TempleTag $item): array => $this->formatRecord($item));

        return Inertia::render('admin/temple-tags/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => TempleTag::query()->count(),
            ],
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'create' => route('admin.temple-tags.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-tags/create', [
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'store' => route('admin.temple-tags.store'),
            ],
        ]);
    }

    public function store(TempleTagRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): TempleTag {
                $trashed = TempleTag::withTrashed()->where('slug', $data['slug'])->whereNotNull('deleted_at')->first();
                $record = $trashed ?? new TempleTag;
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

            return $this->redirectShowWithFlash('admin.temple-tags.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple tag', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = TempleTag::query()->with(['creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-tags/show', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'update' => route('admin.temple-tags.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-tags.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = TempleTag::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-tags/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'show' => route('admin.temple-tags.show', ['id' => $id]),
                'delete' => route('admin.temple-tags.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleTagRequest $request, int $id): RedirectResponse
    {
        try {
            $record = TempleTag::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', trans('admin.messages.notFound'));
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

            return $this->redirectShowWithFlash('admin.temple-tags.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update temple tag', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = TempleTag::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.temple-tags.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple tag', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(TempleTag $record): array
    {
        return [
            'id' => (int) $record->id,
            'name' => $record->name,
            'slug' => $record->slug,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.temple-tags.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-tags.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
