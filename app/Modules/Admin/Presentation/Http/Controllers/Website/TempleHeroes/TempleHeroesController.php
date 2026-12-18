<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHeroes;

use App\Helpers\DateTimeHelper;
use App\Models\TempleHero;
use App\Models\TempleMenu;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleHeroes\TempleHeroRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\User\Application\Services\Hero\TempleHeroDisplayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleHeroesController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'title' => 'title',
        'heroMode' => 'hero_mode',
        'hero_mode' => 'hero_mode',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'sourceType' => 'source_type',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly TempleHeroDisplayService $heroDisplayService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = TempleHero::query()->with(['menu:id,title', 'creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['title', 'slug', 'source_type']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (TempleHero $item): array => $this->formatRecord($item));

        $counts = TempleHero::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return Inertia::render('admin/temple-heroes/index', [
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
                'index' => route('admin.temple-heroes.index'),
                'create' => route('admin.temple-heroes.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-heroes/create', [
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.temple-heroes.index'),
                'store' => route('admin.temple-heroes.store'),
            ],
        ]);
    }

    public function store(TempleHeroRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): TempleHero {
                $trashed = TempleHero::withTrashed()->where('slug', $data['slug'])->whereNotNull('deleted_at')->first();
                $record = $trashed ?? new TempleHero;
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

            $this->heroDisplayService->clearCache();

            return $this->redirectShowWithFlash('admin.temple-heroes.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple hero', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = TempleHero::query()->with(['menu:id,title', 'creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-heroes/show', [
            'item' => $this->formatRecord($record),
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.temple-heroes.index'),
                'update' => route('admin.temple-heroes.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-heroes.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = TempleHero::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-heroes/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-heroes.index'),
                'show' => route('admin.temple-heroes.show', ['id' => $id]),
                'delete' => route('admin.temple-heroes.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleHeroRequest $request, int $id): RedirectResponse
    {
        try {
            $record = TempleHero::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
            }

            $record->fill($request->validated());
            $flashType = 'info';
            $flashMessage = trans('admin.messages.noChanges');
            if ($record->isDirty()) {
                DB::transaction(static function () use ($record): void {
                    $record->updated_by = Auth::guard('admin')->id();
                    $record->save();
                });
                $this->heroDisplayService->clearCache();
                $flashType = 'success';
                $flashMessage = trans('admin.messages.updated');
            }

            return $this->redirectShowWithFlash('admin.temple-heroes.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update temple hero', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = TempleHero::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            $this->heroDisplayService->clearCache();

            return $this->redirectIndexWithFlash('admin.temple-heroes.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple hero', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        $menus = TempleMenu::query()
            ->orderBy('display_order')
            ->get(['id', 'title'])
            ->map(static fn (TempleMenu $m): array => [
                'value' => (string) $m->id,
                'label' => is_array($m->title) ? (string) ($m->title['vi'] ?? '') : (string) $m->title,
            ])
            ->values()
            ->all();

        return [
            'menuOptions' => $menus,
            'heroModeOptions' => [
                ['value' => 'image_text', 'label' => 'Hình nền & Chữ'],
                ['value' => 'color_text', 'label' => 'Nền màu & Chữ'],
                ['value' => 'marquee_text', 'label' => 'Marquee Chữ'],
                ['value' => 'marquee_image', 'label' => 'Marquee Ảnh'],
                ['value' => 'marquee_mixed', 'label' => 'Marquee Ảnh & Chữ'],
                ['value' => 'carousel', 'label' => 'Carousel Slide'],
            ],
            'sourceTypeOptions' => [
                ['value' => 'manual', 'label' => 'Nhập thủ công'],
                ['value' => 'latest_news', 'label' => 'Tin tức mới nhất'],
                ['value' => 'upcoming_event', 'label' => 'Sự kiện sắp tới'],
                ['value' => 'featured_retreat', 'label' => 'Khóa tu nổi bật'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(TempleHero $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'menu_id' => $record->menu_id ? (string) $record->menu_id : null,
            'display_type' => (int) $record->display_type,
            'hero_mode' => $record->hero_mode ?: 'image_text',
            'title' => $record->title,
            'description' => $record->description,
            'background_image' => $record->background_image,
            'background_color' => $record->background_color,
            'text_color' => $record->text_color,
            'cta_text' => $record->cta_text,
            'cta_link' => $record->cta_link,
            'overlay_opacity' => (int) ($record->overlay_opacity ?? 40),
            'marquee_speed' => (int) ($record->marquee_speed ?? 30),
            'autoplay_interval' => (int) ($record->autoplay_interval ?? 5000),
            'display_order' => (int) ($record->display_order ?? 0),
            'items' => is_array($record->items) ? array_values($record->items) : [],
            'source_type' => $record->source_type,
            'source_limit' => (int) $record->source_limit,
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.temple-heroes.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-heroes.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
