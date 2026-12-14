<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationCategory;

use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\CreateTempleNotificationCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\DeleteTempleNotificationCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\GetTempleNotificationCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\UpdateTempleNotificationCategoryUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesAdminCategoryController;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCategory\TempleNotificationCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCategory\TempleNotificationCategoryViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple Notification Categories.
 */
class TempleNotificationCategoryController extends Controller
{
    use HandlesAdminCategoryController;

    private const SORT_COLUMN_MAP = [
        'notificationCategoryName' => 'notification_category_name',
        'notification_category_name' => 'notification_category_name',
        'parentId' => 'parent_id',
        'parent_id' => 'parent_id',
        'slug' => 'slug',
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
        private readonly CreateTempleNotificationCategoryUseCase $createUseCase,
        private readonly GetTempleNotificationCategoryDetailUseCase $getDetailUseCase,
        private readonly UpdateTempleNotificationCategoryUseCase $updateUseCase,
        private readonly DeleteTempleNotificationCategoryUseCase $deleteUseCase,
        private readonly TempleNotificationCategoryService $service,
        private readonly TempleNotificationCategoryDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->service->getPaginated($filters);
        $userNames = $this->resolveUserNames($paginator->items());

        $paginator->through(
            fn (TempleNotificationCategoryEntity $entity): TempleNotificationCategoryViewModel => $this->mapEntityToViewModel($entity, $userNames)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-notification-category/index', [
            'categories' => $paginator,
            'totalCategories' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalDeletedData' => $stats['deleted'],
            'totalHidden' => $stats['hidden'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.temple-notification-category.index'),
                'create' => route('admin.temple-notification-category.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-notification-category/create', [
            'parentCategories' => $this->getParentCategoryOptions(),
            'urls' => [
                'index' => route('admin.temple-notification-category.index'),
                'store' => route('admin.temple-notification-category.store'),
            ],
        ]);
    }

    public function store(TempleNotificationCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $entity = $this->createUseCase->execute($data, $this->resolveAdminUserId());

            return redirect()
                ->route('admin.temple-notification-category.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage())
                ->withErrors(['parent_id' => $exception->getMessage()]);
        } catch (\Throwable $exception) {
            $this->logError('Failed to store temple notification category', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleNotificationCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/temple-notification-category/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'parentCategories' => $this->getParentCategoryOptions($id),
                'urls' => [
                    'index' => route('admin.temple-notification-category.index'),
                    'update' => route('admin.temple-notification-category.update', $id),
                    'deleteConfirmation' => route('admin.temple-notification-category.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load temple notification category detail');
    }

    public function update(TempleNotificationCategoryRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        try {
            $result = $this->updateUseCase->execute($id, $data, $this->resolveAdminUserId());

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-notification-category.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-notification-category.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage())
                ->withErrors(['parent_id' => $exception->getMessage()]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update temple notification category', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleNotificationCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);
            $children = array_map(
                fn (TempleNotificationCategoryEntity $child): array => [
                    'id' => $child->getId(),
                    'title' => $child->getNotificationCategoryName(),
                ],
                $this->service->getChildCategories($id)
            );
            $campaigns = $this->service->getAssociatedCampaigns($id);

            return Inertia::render('admin/temple-notification-category/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'children' => $children,
                'campaigns' => $campaigns,
                'urls' => [
                    'index' => route('admin.temple-notification-category.index'),
                    'delete' => route('admin.temple-notification-category.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for temple notification category');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.temple-notification-category.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete temple notification category', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    protected function indexRouteName(): string
    {
        return 'admin.temple-notification-category.index';
    }

    /**
     * @return array<string, string>
     */
    protected function sortColumnMap(): array
    {
        return self::SORT_COLUMN_MAP;
    }

    private function resolveAdminUserId(): ?int
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        return $userId !== null ? (int) $userId : null;
    }

    /**
     * @param  callable(TempleNotificationCategoryEntity): Response  $onLoaded
     */
    private function withLoadedCategory(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);

            return $onLoaded($entity);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError($errorLogMessage, $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return list<TempleNotificationCategoryViewModel>
     */
    private function getParentCategoryOptions(?int $excludeId = null): array
    {
        return array_values(array_map(
            fn (TempleNotificationCategoryEntity $entity): TempleNotificationCategoryViewModel => TempleNotificationCategoryViewModel::fromEntity($entity),
            $this->service->getAvailableParents($excludeId)
        ));
    }

    /**
     * @param  array<int, string>  $userNames
     */
    private function mapEntityToViewModel(TempleNotificationCategoryEntity $entity, array $userNames = []): TempleNotificationCategoryViewModel
    {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();

        return TempleNotificationCategoryViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
        );
    }
}
