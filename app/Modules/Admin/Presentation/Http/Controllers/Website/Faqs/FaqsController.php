<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Faqs;

use App\Helpers\DateTimeHelper;
use App\Models\Faq;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\Faqs\FaqRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class FaqsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'question' => 'question',
        'category' => 'category',
        'displayOrder' => 'display_order',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP, 'displayOrder', 'asc');
        $query = Faq::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['question', 'answer', 'category', 'slug']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (Faq $item): array => $this->formatRecord($item));

        $counts = Faq::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return Inertia::render('admin/faqs/index', [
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
                'index' => route('admin.faqs.index'),
                'create' => route('admin.faqs.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/faqs/create', [
            'categoryOptions' => array_map(static fn (string $c): array => ['value' => $c, 'label' => ucfirst($c)], FaqRequest::VALID_CATEGORIES),
            'urls' => [
                'index' => route('admin.faqs.index'),
                'store' => route('admin.faqs.store'),
            ],
        ]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): Faq {
                $trashed = Faq::withTrashed()->where('slug', $data['slug'])->whereNotNull('deleted_at')->first();
                $record = $trashed ?? new Faq;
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

            return $this->redirectShowWithFlash('admin.faqs.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create FAQ', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = Faq::query()->with(['creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/faqs/show', [
            'item' => $this->formatRecord($record),
            'categoryOptions' => array_map(static fn (string $c): array => ['value' => $c, 'label' => ucfirst($c)], FaqRequest::VALID_CATEGORIES),
            'urls' => [
                'index' => route('admin.faqs.index'),
                'update' => route('admin.faqs.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.faqs.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = Faq::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/faqs/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.faqs.index'),
                'show' => route('admin.faqs.show', ['id' => $id]),
                'delete' => route('admin.faqs.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(FaqRequest $request, int $id): RedirectResponse
    {
        try {
            $record = Faq::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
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

            return $this->redirectShowWithFlash('admin.faqs.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update FAQ', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = Faq::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.faqs.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete FAQ', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(Faq $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'category' => $record->category,
            'question' => $record->question,
            'answer' => $record->answer,
            'display_order' => (int) $record->display_order,
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.faqs.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.faqs.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
