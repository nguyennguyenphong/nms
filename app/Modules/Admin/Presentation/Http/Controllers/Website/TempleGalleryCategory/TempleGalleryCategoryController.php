<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleGalleryCategory;

use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryMediaHelper;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\CreateTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\DeleteTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetTempleGalleryCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\UpdateTempleGalleryCategoryUseCase;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesAdminCategoryController;
use App\Modules\Admin\Presentation\Http\Requests\TempleGalleryCategory\TempleGalleryCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory\TempleGalleryCategoryViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple Gallery Categories.
 */
class TempleGalleryCategoryController extends Controller
{
    use HandlesAdminCategoryController;

    private const SORT_COLUMN_MAP = [
        'galleryCategoryName' => 'gallery_category_name',
        'gallery_category_name' => 'gallery_category_name',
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
        private readonly CreateTempleGalleryCategoryUseCase $createUseCase,
        private readonly GetTempleGalleryCategoryDetailUseCase $getDetailUseCase,
        private readonly UpdateTempleGalleryCategoryUseCase $updateUseCase,
        private readonly DeleteTempleGalleryCategoryUseCase $deleteUseCase,
        private readonly TempleGalleryCategoryService $service,
        private readonly TempleGalleryCategoryDataTableService $dataTableService,
        private readonly TempleGalleryCategoryMediaHelper $mediaHelper,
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
            fn (TempleGalleryCategoryEntity $entity): TempleGalleryCategoryViewModel => $this->mapEntityToViewModel($entity, $userNames)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-gallery-category/index', [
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
                'index' => route('admin.temple-gallery-category.index'),
                'create' => route('admin.temple-gallery-category.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-gallery-category/create', [
            'parentCategories' => $this->getParentCategoryOptions(),
            'urls' => [
                'index' => route('admin.temple-gallery-category.index'),
                'store' => route('admin.temple-gallery-category.store'),
            ],
        ]);
    }

    public function store(TempleGalleryCategoryRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStorePayload($request);
        $uploadedPath = is_string($data['cover_image'] ?? null) ? $data['cover_image'] : null;

        try {
            $entity = $this->createUseCase->execute($data, $this->resolveAdminUserId());

            return redirect()
                ->route('admin.temple-gallery-category.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            $this->mediaHelper->cleanupOrphanedUpload($uploadedPath);

            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->mediaHelper->cleanupOrphanedUpload($uploadedPath);
            $this->logError('Failed to store temple gallery category', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleGalleryCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/temple-gallery-category/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'parentCategories' => $this->getParentCategoryOptions($id),
                'urls' => [
                    'index' => route('admin.temple-gallery-category.index'),
                    'update' => route('admin.temple-gallery-category.update', $id),
                    'deleteConfirmation' => route('admin.temple-gallery-category.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load temple gallery category detail');
    }

    public function update(TempleGalleryCategoryRequest $request, int $id): RedirectResponse
    {
        $existingCoverImage = null;
        try {
            $existingCoverImage = $this->getDetailUseCase->execute($id)->getCoverImage();
        } catch (\Throwable) {
            // Handled downstream by updateUseCase if missing
        }

        $data = $this->mediaHelper->prepareUpdatePayload($request, $existingCoverImage);
        $uploadedPath = is_string($data['cover_image'] ?? null) ? $data['cover_image'] : null;

        try {
            $result = $this->updateUseCase->execute($id, $data, $this->resolveAdminUserId());

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-gallery-category.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-gallery-category.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $this->mediaHelper->cleanupOrphanedUpload($uploadedPath, $existingCoverImage);
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $exception) {
            $this->mediaHelper->cleanupOrphanedUpload($uploadedPath, $existingCoverImage);
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            $this->mediaHelper->cleanupOrphanedUpload($uploadedPath, $existingCoverImage);
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->mediaHelper->cleanupOrphanedUpload($uploadedPath, $existingCoverImage);
            $this->logError('Failed to update temple gallery category', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleGalleryCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);
            $children = array_map(
                fn (TempleGalleryCategoryEntity $child): array => [
                    'id' => $child->getId(),
                    'title' => $child->getGalleryCategoryName(),
                ],
                $this->service->getChildCategories($id)
            );
            $galleries = $this->service->getAssociatedGalleries($id);

            return Inertia::render('admin/temple-gallery-category/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'children' => $children,
                'galleries' => $galleries,
                'urls' => [
                    'index' => route('admin.temple-gallery-category.index'),
                    'delete' => route('admin.temple-gallery-category.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for temple gallery category');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.temple-gallery-category.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete temple gallery category', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    protected function indexRouteName(): string
    {
        return 'admin.temple-gallery-category.index';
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
     * @param  callable(TempleGalleryCategoryEntity): Response  $onLoaded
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
     * @return list<TempleGalleryCategoryViewModel>
     */
    private function getParentCategoryOptions(?int $excludeId = null): array
    {
        return array_values(array_map(
            fn (TempleGalleryCategoryEntity $entity): TempleGalleryCategoryViewModel => TempleGalleryCategoryViewModel::fromEntity($entity),
            $this->service->getAvailableParents($excludeId)
        ));
    }

    /**
     * @param  array<int, string>  $userNames
     */
    private function mapEntityToViewModel(TempleGalleryCategoryEntity $entity, array $userNames = []): TempleGalleryCategoryViewModel
    {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();

        return TempleGalleryCategoryViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
        );
    }
}
