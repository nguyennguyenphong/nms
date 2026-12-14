<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleGallery;

use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryDataTableService;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryMediaHelper;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesAdminCategoryController;
use App\Modules\Admin\Presentation\Http\Requests\TempleGallery\TempleGalleryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleGallery\TempleGalleryViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory\TempleGalleryCategoryViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple Galleries.
 */
class TempleGalleryController extends Controller
{
    use HandlesAdminCategoryController;

    private const SORT_COLUMN_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'status' => 'status',
        'eventDate' => 'event_date',
        'event_date' => 'event_date',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'viewCount' => 'view_count',
        'view_count' => 'view_count',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly TempleGalleryService $service,
        private readonly TempleGalleryCategoryService $categoryService,
        private readonly TempleGalleryDataTableService $dataTableService,
        private readonly TempleGalleryMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $filters['category_id'] = $request->query('category_id');
        $filters['status'] = $request->query('status');

        $paginator = $this->service->getPaginated($filters);
        $galleries = $paginator->through(
            static fn (TempleGalleryEntity $entity): TempleGalleryViewModel => TempleGalleryViewModel::fromEntity($entity)
        );
        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-gallery/index', [
            'galleries' => $galleries,
            'totalGalleries' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalHidden' => $stats['hidden'],
            'totalDeleted' => $stats['deleted'],
            'categories' => $this->getCategoryViewModels(),
            'publicationStatuses' => PublicationStatus::toSelectOptions(),
            'filters' => [
                'search' => $filters['search'],
                'categoryId' => $filters['category_id'] ? (string) $filters['category_id'] : null,
                'status' => $filters['status'] ? (string) $filters['status'] : null,
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.temple-gallery.index'),
                'create' => route('admin.temple-gallery.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-gallery/create', [
            'categories' => $this->getCategoryViewModels(),
            'publicationStatuses' => PublicationStatus::toSelectOptions(),
            'urls' => [
                'index' => route('admin.temple-gallery.index'),
                'store' => route('admin.temple-gallery.store'),
            ],
        ]);
    }

    public function store(TempleGalleryRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStorePayload($request);
        $uploadedPaths = [
            is_string($data['thumbnail'] ?? null) ? $data['thumbnail'] : null,
            is_string($data['banner'] ?? null) ? $data['banner'] : null,
        ];

        try {
            $dto = TempleGalleryDTO::forCreate($data, $this->resolveAdminUserId());
            $entity = $this->service->create($dto);

            return redirect()
                ->route('admin.temple-gallery.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $e) {
            $this->mediaHelper->cleanupOrphanedUploads($uploadedPaths);

            return $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->mediaHelper->cleanupOrphanedUploads($uploadedPaths);
            $this->logError('Failed to store temple gallery', $e);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedGallery($id, function (TempleGalleryEntity $entity) use ($id): Response {
            return Inertia::render('admin/temple-gallery/show', [
                'item' => TempleGalleryViewModel::fromEntity($entity),
                'categories' => $this->getCategoryViewModels(),
                'publicationStatuses' => PublicationStatus::toSelectOptions(),
                'urls' => [
                    'index' => route('admin.temple-gallery.index'),
                    'update' => route('admin.temple-gallery.update', $id),
                    'deleteConfirmation' => route('admin.temple-gallery.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load temple gallery detail');
    }

    public function show(int $id): Response|RedirectResponse
    {
        return $this->detail($id);
    }

    public function update(TempleGalleryRequest $request, int $id): RedirectResponse
    {
        $existingThumbnail = null;
        $existingBanner = null;
        try {
            $existing = $this->service->getByCode($id);
            $existingThumbnail = $existing->getThumbnail();
            $existingBanner = $existing->getBanner();
        } catch (\Throwable) {
            // Handled downstream by service->update if missing
        }

        $data = $this->mediaHelper->prepareUpdatePayload($request, $existingThumbnail, $existingBanner);
        $newUploads = array_filter([
            ($data['thumbnail'] ?? null) !== $existingThumbnail ? ($data['thumbnail'] ?? null) : null,
            ($data['banner'] ?? null) !== $existingBanner ? ($data['banner'] ?? null) : null,
        ], static fn (mixed $v): bool => is_string($v));

        try {
            $dto = TempleGalleryDTO::forUpdate($id, $data, $this->resolveAdminUserId());
            $result = $this->service->update($id, $dto);

            return $result->isDirty
                ? redirect()
                    ->route('admin.temple-gallery.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-gallery.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $this->mediaHelper->cleanupOrphanedUploads($newUploads);

            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $e) {
            $this->mediaHelper->cleanupOrphanedUploads($newUploads);

            return $this->redirectBackWithError($e->getMessage());
        } catch (NotFoundException) {
            $this->mediaHelper->cleanupOrphanedUploads($newUploads);

            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->mediaHelper->cleanupOrphanedUploads($newUploads);
            $this->logError('Failed to update temple gallery', $e, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedGallery($id, function (TempleGalleryEntity $entity) use ($id): Response {
            return Inertia::render('admin/temple-gallery/delete', [
                'item' => TempleGalleryViewModel::fromEntity($entity),
                'itemsCount' => $this->service->getItemsCount($id),
                'urls' => [
                    'index' => route('admin.temple-gallery.index'),
                    'delete' => route('admin.temple-gallery.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for temple gallery');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->service->delete($id, $this->resolveAdminUserId());

            return redirect()
                ->route('admin.temple-gallery.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to delete temple gallery', $e, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    protected function indexRouteName(): string
    {
        return 'admin.temple-gallery.index';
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
     * @param  callable(TempleGalleryEntity): Response  $onLoaded
     */
    private function withLoadedGallery(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->service->getByCode($id);

            return $onLoaded($entity);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError($errorLogMessage, $e, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return list<TempleGalleryCategoryViewModel>
     */
    private function getCategoryViewModels(): array
    {
        return array_values(array_map(
            static fn ($cat): TempleGalleryCategoryViewModel => TempleGalleryCategoryViewModel::fromEntity($cat),
            $this->categoryService->getActive(),
        ));
    }
}
