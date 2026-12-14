<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationCampaign;

use App\Models\TempleNotificationCategory;
use App\Models\TempleNotificationTemplate;
use App\Modules\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignDataTableService;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Application\UseCases\TempleNotificationCampaign\CreateTempleNotificationCampaignUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCampaign\GetAllTempleNotificationCampaignUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCampaign\GetTempleNotificationCampaignDetailUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Modules\Admin\Domain\Enums\NotificationCampaignStatus;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Domain\Enums\NotificationScheduleType;
use App\Modules\Admin\Domain\Enums\NotificationTargetType;
use App\Modules\Admin\Domain\Enums\SubscriptionFrequency;
use App\Modules\Admin\Domain\Enums\SubscriptionType;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCampaign\TempleNotificationCampaignRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign\TempleNotificationCampaignViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Web Administration Controller for managing Temple Notification Campaigns.
 */
class TempleNotificationCampaignController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'id' => 'id',
        'title' => 'title',
        'channel' => 'channel',
        'targetType' => 'target_type',
        'target_type' => 'target_type',
        'scheduleType' => 'schedule_type',
        'schedule_type' => 'schedule_type',
        'scheduledAt' => 'scheduled_at',
        'scheduled_at' => 'scheduled_at',
        'sentAt' => 'sent_at',
        'sent_at' => 'sent_at',
        'status' => 'status',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateTempleNotificationCampaignUseCase $createUseCase,
        private readonly GetAllTempleNotificationCampaignUseCase $getAllUseCase,
        private readonly GetTempleNotificationCampaignDetailUseCase $getDetailUseCase,
        private readonly TempleNotificationCampaignService $service,
        private readonly TempleNotificationCampaignDataTableService $dataTableService,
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
            'notification_category_id' => $filters['categoryId'],
            'status' => $filters['status'],
            'sort_by' => self::SORT_COLUMN_MAP[$filters['sortBy']] ?? 'updated_at',
            'sort_dir' => $filters['sortDir'],
            'per_page' => $filters['perPage'],
            'page' => $filters['page'],
        ]);

        $campaigns = $paginator->through(
            static fn (TempleNotificationCampaignEntity $entity): TempleNotificationCampaignViewModel => TempleNotificationCampaignViewModel::fromEntity($entity)
        );
        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-notification-campaign/index', [
            'campaigns' => $campaigns,
            'totalCampaigns' => $stats['total'],
            'totalDraft' => $stats['draft'],
            'totalScheduled' => $stats['scheduled'],
            'totalCompleted' => $stats['completed'],
            'totalDeleted' => $stats['deleted'],
            'categories' => $this->getCategoryOptions(),
            'statuses' => NotificationCampaignStatus::toSelectOptions(),
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.temple-notification-campaign.index'),
                'create' => route('admin.temple-notification-campaign.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-notification-campaign/create', [
            ...$this->sharedFormOptions(),
            'urls' => [
                'index' => route('admin.temple-notification-campaign.index'),
                'store' => route('admin.temple-notification-campaign.store'),
            ],
        ]);
    }

    public function store(TempleNotificationCampaignRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createUseCase->execute($request->validated());

            return redirect()
                ->route('admin.temple-notification-campaign.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with([
                    'type' => 'error',
                    'message' => $e->getMessage(),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to store temple notification campaign', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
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
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/temple-notification-campaign/show', [
                'item' => TempleNotificationCampaignViewModel::fromEntity($entity),
                ...$this->sharedFormOptions($entity->getTemplateId()),
                'urls' => [
                    'index' => route('admin.temple-notification-campaign.index'),
                    'update' => route('admin.temple-notification-campaign.update', $id),
                    'deleteConfirmation' => route('admin.temple-notification-campaign.confirmDelete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-campaign.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to load temple notification campaign detail', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.temple-notification-campaign.index')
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

    public function update(TempleNotificationCampaignRequest $request, int $id): RedirectResponse
    {
        try {
            $dto = TempleNotificationCampaignDTO::forUpdate(
                $request->validated(),
                $id,
                $this->resolveAdminUserId(),
            );
            $result = $this->service->update($dto);

            return $result->isDirty
                ? redirect()
                    ->route('admin.temple-notification-campaign.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-notification-campaign.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            return redirect()
                ->back()
                ->withInput()
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.concurrency'),
                ]);
        } catch (BusinessException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with([
                    'type' => 'error',
                    'message' => $e->getMessage(),
                ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-campaign.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to update temple notification campaign', [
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
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/temple-notification-campaign/delete', [
                'item' => TempleNotificationCampaignViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.temple-notification-campaign.index'),
                    'delete' => route('admin.temple-notification-campaign.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-campaign.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to load delete confirmation for temple notification campaign', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.temple-notification-campaign.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.error'),
                ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->service->delete($id);

            return redirect()
                ->route('admin.temple-notification-campaign.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return redirect()
                ->route('admin.temple-notification-campaign.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple notification campaign', [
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
     * @return array<string, mixed>
     */
    private function sharedFormOptions(?int $currentTemplateId = null): array
    {
        return [
            'categories' => $this->getCategoryOptions(),
            'templates' => $this->getAvailableTemplates($currentTemplateId),
            'statuses' => NotificationCampaignStatus::toSelectOptions(),
            'channels' => NotificationChannel::toSelectOptions(),
            'targetTypes' => NotificationTargetType::toSelectOptions(),
            'scheduleTypes' => NotificationScheduleType::toSelectOptions(),
            'subscriptionTypes' => SubscriptionType::toSelectOptions(),
            'subscriptionFrequencies' => SubscriptionFrequency::toSelectOptions(),
        ];
    }

    /**
     * @return list<array{id: int, notification_category_name: string}>
     */
    private function getCategoryOptions(): array
    {
        return TempleNotificationCategory::query()
            ->where('is_active', true)
            ->orderBy('display_order', 'asc')
            ->get(['id', 'notification_category_name'])
            ->map(static fn (TempleNotificationCategory $category): array => [
                'id' => (int) $category->id,
                'notification_category_name' => (string) $category->notification_category_name,
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, name: string, channel: string, subject: ?string, is_active: bool}>
     */
    private function getAvailableTemplates(?int $currentTemplateId = null): array
    {
        return TempleNotificationTemplate::query()
            ->when(
                $currentTemplateId !== null,
                static fn ($query) => $query->withTrashed()->where(static function ($q) use ($currentTemplateId): void {
                    $q->where(static function ($active) {
                        $active->where('is_active', true)->whereNull('deleted_at');
                    })->orWhere('id', $currentTemplateId);
                }),
                static fn ($query) => $query->where('is_active', true),
            )
            ->orderBy('name')
            ->get(['id', 'name', 'channel', 'subject', 'is_active'])
            ->map(static fn (TempleNotificationTemplate $template): array => [
                'id' => (int) $template->id,
                'name' => (string) $template->name,
                'channel' => (string) $template->channel,
                'subject' => $template->subject,
                'is_active' => (bool) $template->is_active,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array{search: ?string, categoryId: ?string, status: ?string, sortBy: string, sortDir: string, perPage: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('categoryId', $request->query('notification_category_id'));
        $status = $request->query('status');
        $rawSortBy = (string) $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $sortBy = match ($rawSortBy) {
            'target_type' => 'targetType',
            'schedule_type' => 'scheduleType',
            'scheduled_at' => 'scheduledAt',
            'sent_at' => 'sentAt',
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
            'categoryId' => is_scalar($categoryId) && (string) $categoryId !== '' ? (string) $categoryId : null,
            'status' => is_string($status) && $status !== '' ? $status : null,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }

    private function resolveAdminUserId(): ?int
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        return $userId !== null ? (int) $userId : null;
    }
}
