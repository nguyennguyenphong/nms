<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Faqs;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\Faqs\FaqRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class FaqsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'question' => 'question',
        'category' => 'category',
        'showOnWebsite' => 'show_on_website',
        'show_on_website' => 'show_on_website',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly FaqService $service,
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

        return Inertia::render('admin/faqs/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => Inertia::defer(fn (): array => $this->service->stats()),
            'urls' => [
                'index' => route('admin.faqs.index'),
                'create' => route('admin.faqs.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/faqs/create', [
            ...$this->service->formOptions(),
            'urls' => [
                'index' => route('admin.faqs.index'),
                'store' => route('admin.faqs.store'),
            ],
        ]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        try {
            $adminId = Auth::guard('admin')->id();
            $model = $this->service->storeRecord(
                $request->validated(),
                is_numeric($adminId) ? (int) $adminId : null,
            );

            return $this->redirectShowWithFlash('admin.faqs.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create FAQ', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findRecord($id, true);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/faqs/show', [
            'item' => $this->service->formatRecord($record),
            ...$this->service->formOptions(),
            'urls' => [
                'index' => route('admin.faqs.index'),
                'update' => route('admin.faqs.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.faqs.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findRecord($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/faqs/delete', [
            'item' => $this->service->formatRecord($record),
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
            $record = $this->service->findRecord($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
            }

            $adminId = Auth::guard('admin')->id();
            $changed = $this->service->updateRecord(
                $record,
                $request->validated(),
                is_numeric($adminId) ? (int) $adminId : null,
            );

            return $this->redirectShowWithFlash(
                'admin.faqs.show',
                $id,
                $changed ? 'success' : 'info',
                $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges'),
            );
        } catch (\Throwable $e) {
            Log::error('Failed to update FAQ', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findRecord($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.faqs.index', 'error', trans('admin.messages.notFound'));
            }

            $adminId = Auth::guard('admin')->id();
            $this->service->deleteRecord($record, is_numeric($adminId) ? (int) $adminId : null);

            return $this->redirectIndexWithFlash('admin.faqs.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete FAQ', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
