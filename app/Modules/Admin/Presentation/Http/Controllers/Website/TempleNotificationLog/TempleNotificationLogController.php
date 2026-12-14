<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogDataTableService;
use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\DeleteTempleNotificationLogUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\GetTempleNotificationLogDetailUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationLog\TempleNotificationLogViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Web Administration Controller for inspecting Temple Notification Logs.
 */
class TempleNotificationLogController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'id' => 'id',
        'channel' => 'channel',
        'status' => 'status',
        'sentAt' => 'sent_at',
        'sent_at' => 'sent_at',
        'deliveredAt' => 'delivered_at',
        'delivered_at' => 'delivered_at',
        'openedAt' => 'opened_at',
        'opened_at' => 'opened_at',
        'clickedAt' => 'clicked_at',
        'clicked_at' => 'clicked_at',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly GetTempleNotificationLogDetailUseCase $getDetailUseCase,
        private readonly DeleteTempleNotificationLogUseCase $deleteUseCase,
        private readonly TempleNotificationLogService $service,
        private readonly TempleNotificationLogDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->service->getPaginated([
            'search' => $filters['search'],
            'sort_by' => self::SORT_COLUMN_MAP[$filters['sortBy']] ?? 'updated_at',
            'sort_dir' => $filters['sortDir'],
            'per_page' => $filters['perPage'],
            'page' => $filters['page'],
        ]);

        $logs = $paginator->through(
            static fn (TempleNotificationLogEntity $entity): TempleNotificationLogViewModel => TempleNotificationLogViewModel::fromEntity($entity)
        );
        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-notification-log/index', [
            'logs' => $logs,
            'totalLogs' => $stats['total'],
            'totalSent' => $stats['sent'],
            'totalDelivered' => $stats['delivered'],
            'totalFailed' => $stats['failed'],
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.temple-notification-log.index'),
            ],
        ]);
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/temple-notification-log/show', [
                'item' => TempleNotificationLogViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.temple-notification-log.index'),
                    'deleteConfirmation' => route('admin.temple-notification-log.confirmDelete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-log.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to load temple notification log detail', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.temple-notification-log.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.error'),
                ]);
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        return $this->detail($id);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/temple-notification-log/delete', [
                'item' => TempleNotificationLogViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.temple-notification-log.index'),
                    'delete' => route('admin.temple-notification-log.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-log.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to load delete confirmation for temple notification log', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.temple-notification-log.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.error'),
                ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.temple-notification-log.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-log.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple notification log', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.error'),
                ]);
        }
    }

    /**
     * @return array{search: ?string, sortBy: string, sortDir: string, perPage: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $rawSortBy = (string) $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $sortBy = match ($rawSortBy) {
            'sent_at' => 'sentAt',
            'delivered_at' => 'deliveredAt',
            'opened_at' => 'openedAt',
            'clicked_at' => 'clickedAt',
            'created_at' => 'createdAt',
            'updated_at' => 'updatedAt',
            default => array_key_exists($rawSortBy, self::SORT_COLUMN_MAP) ? $rawSortBy : 'updatedAt',
        };

        $sortDir = strtolower((string) $request->query('sortDir', $request->query('sort_dir', 'desc')));
        if (! in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'desc';
        }

        $perPage = (int) $request->query('perPage', $request->query('per_page', 10));
        if (! in_array($perPage, self::PER_PAGE_OPTIONS, true)) {
            $perPage = 10;
        }

        $page = max(1, (int) $request->query('page', 1));

        return [
            'search' => $search !== '' ? $search : null,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }
}
