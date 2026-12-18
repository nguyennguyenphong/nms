<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAchievements;

use App\Helpers\DateTimeHelper;
use App\Models\TempleAchievement;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleAchievements\TempleAchievementRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleAchievementsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'achievementName' => 'achievement_name',
        'achievement_name' => 'achievement_name',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP, 'displayOrder', 'asc');
        $query = TempleAchievement::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['achievement_name', 'slug']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (TempleAchievement $item): array => $this->formatRecord($item));

        $counts = TempleAchievement::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return Inertia::render('admin/temple-achievements/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'active' => (int) ($counts?->active_count ?? 0),
                'inactive' => (int) (($counts?->total ?? 0) - ($counts?->active_count ?? 0)),
            ],
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'create' => route('admin.temple-achievements.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-achievements/create', [
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'store' => route('admin.temple-achievements.store'),
            ],
        ]);
    }

    public function store(TempleAchievementRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): TempleAchievement {
                $trashed = TempleAchievement::withTrashed()->where('slug', $data['slug'])->whereNotNull('deleted_at')->first();
                $record = $trashed ?? new TempleAchievement;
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

            return $this->redirectShowWithFlash('admin.temple-achievements.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple achievement', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = TempleAchievement::query()->with(['creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-achievements/show', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'update' => route('admin.temple-achievements.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-achievements.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = TempleAchievement::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-achievements/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'show' => route('admin.temple-achievements.show', ['id' => $id]),
                'delete' => route('admin.temple-achievements.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleAchievementRequest $request, int $id): RedirectResponse
    {
        try {
            $record = TempleAchievement::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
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

            return $this->redirectShowWithFlash('admin.temple-achievements.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update temple achievement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = TempleAchievement::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.temple-achievements.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple achievement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(TempleAchievement $record): array
    {
        return [
            'id' => (int) $record->id,
            'achievement_name' => $record->achievement_name,
            'slug' => $record->slug,
            'achievement_image' => $record->achievement_image,
            'achievement_icon' => $record->achievement_icon,
            'achievement_icon_color' => $record->achievement_icon_color,
            'display_order' => (int) $record->display_order,
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.temple-achievements.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-achievements.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
