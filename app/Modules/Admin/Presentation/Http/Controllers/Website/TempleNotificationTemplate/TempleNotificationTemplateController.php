<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationTemplate;

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationTemplate as TempleNotificationTemplateModel;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateDataTableService;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\CreateTempleNotificationTemplateUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\DeleteTempleNotificationTemplateUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\GetAllTempleNotificationTemplateUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\GetTempleNotificationTemplateDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\UpdateTempleNotificationTemplateUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationTemplate\TempleNotificationTemplateRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationTemplate\TempleNotificationTemplateViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Web Administration Controller for managing Temple Notification Templates.
 */
class TempleNotificationTemplateController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'id' => 'id',
        'name' => 'name',
        'slug' => 'slug',
        'channel' => 'channel',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateTempleNotificationTemplateUseCase $createUseCase,
        private readonly GetAllTempleNotificationTemplateUseCase $getAllUseCase,
        private readonly GetTempleNotificationTemplateDetailUseCase $getDetailUseCase,
        private readonly UpdateTempleNotificationTemplateUseCase $updateUseCase,
        private readonly DeleteTempleNotificationTemplateUseCase $deleteUseCase,
        private readonly TempleNotificationTemplateDataTableService $dataTableService,
        private readonly TempleNotificationTemplateService $service,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllUseCase->execute([
            'search' => $filters['search'],
            'channel' => $filters['channel'],
            'is_active' => $filters['isActive'],
            'sort_by' => self::SORT_COLUMN_MAP[$filters['sortBy']] ?? 'updated_at',
            'sort_dir' => $filters['sortDir'],
            'per_page' => $filters['perPage'],
            'page' => $filters['page'],
        ]);

        $templates = $paginator->through(
            static fn (TempleNotificationTemplateEntity $entity): TempleNotificationTemplateViewModel => TempleNotificationTemplateViewModel::fromEntity($entity)
        );
        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-notification-template/index', [
            'templates' => $templates,
            'totalTemplates' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalInactive' => $stats['inactive'],
            'totalDeleted' => $stats['deleted'],
            'channels' => $this->getSelectableChannels(),
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.temple-notification-template.index'),
                'create' => route('admin.temple-notification-template.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        $usedChannels = TempleNotificationTemplateModel::query()
            ->pluck('channel')
            ->unique()
            ->values()
            ->all();

        return Inertia::render('admin/temple-notification-template/create', [
            'channels' => $this->getSelectableChannels(),
            'usedChannels' => $usedChannels,
            'urls' => [
                'index' => route('admin.temple-notification-template.index'),
                'store' => route('admin.temple-notification-template.store'),
            ],
        ]);
    }

    public function store(TempleNotificationTemplateRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createUseCase->execute($request->validated());

            return redirect()
                ->route('admin.temple-notification-template.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to store temple notification template', [
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.error'),
                ]);
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $item = TempleNotificationTemplateViewModel::fromEntity($this->getDetailUseCase->execute($id));
            $usedChannels = TempleNotificationTemplateModel::query()
                ->where('id', '!=', $id)
                ->pluck('channel')
                ->unique()
                ->values()
                ->all();

            return Inertia::render('admin/temple-notification-template/show', [
                'item' => $item,
                'channels' => $this->getSelectableChannels(),
                'usedChannels' => $usedChannels,
                'urls' => [
                    'index' => route('admin.temple-notification-template.index'),
                    'update' => route('admin.temple-notification-template.update', $id),
                    'deleteConfirmation' => route('admin.temple-notification-template.confirmDelete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-template.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to load temple notification template detail', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.temple-notification-template.index')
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

    public function update(TempleNotificationTemplateRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateUseCase->execute($id, $request->validated());

            return $result->isDirty
                ? redirect()
                    ->route('admin.temple-notification-template.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-notification-template.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-template.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to update temple notification template', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.error'),
                ]);
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $item = TempleNotificationTemplateViewModel::fromEntity($this->getDetailUseCase->execute($id));
            $campaignCount = TempleNotificationCampaign::withTrashed()
                ->where('template_id', $item->id)
                ->count();
            $campaigns = TempleNotificationCampaign::query()
                ->where('template_id', $item->id)
                ->orderByDesc('id')
                ->limit(10)
                ->get(['id', 'title'])
                ->map(static fn (TempleNotificationCampaign $campaign): array => [
                    'id' => (int) $campaign->id,
                    'title' => (string) $campaign->title,
                ])
                ->values()
                ->all();

            return Inertia::render('admin/temple-notification-template/delete', [
                'item' => $item,
                'campaignCount' => $campaignCount,
                'campaigns' => $campaigns,
                'urls' => [
                    'index' => route('admin.temple-notification-template.index'),
                    'delete' => route('admin.temple-notification-template.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-template.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to load delete confirmation for temple notification template', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.temple-notification-template.index')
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
                ->route('admin.temple-notification-template.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-template.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple notification template', [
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
     * @return list<array{value: string, label: string}>
     */
    private function getSelectableChannels(): array
    {
        return array_values(array_filter(
            NotificationChannel::toSelectOptions(),
            static fn (array $option): bool => $option['value'] !== NotificationChannel::ALL->value,
        ));
    }

    /**
     * @return array{search: ?string, channel: ?string, isActive: ?string, sortBy: string, sortDir: string, perPage: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $channel = $request->query('channel');
        $isActive = $request->query('isActive', $request->query('is_active'));
        $rawSortBy = (string) $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $sortBy = match ($rawSortBy) {
            'is_active' => 'isActive',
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
            'channel' => is_string($channel) && $channel !== '' ? $channel : null,
            'isActive' => is_scalar($isActive) && (string) $isActive !== '' ? (string) $isActive : null,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }
}
