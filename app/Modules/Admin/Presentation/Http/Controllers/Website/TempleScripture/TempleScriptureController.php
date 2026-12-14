<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScripture;

use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureDataTableService;
use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureMediaHelper;
use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use App\Modules\Admin\Application\UseCases\TempleScripture\CreateTempleScriptureUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\DeleteTempleScriptureUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\GetAllTempleScriptureUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\GetTempleScriptureDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\UpdateTempleScriptureUseCase;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleScripture\TempleScriptureRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleScripture\TempleScriptureViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple Scriptures.
 */
class TempleScriptureController extends Controller
{
    private const ALLOWED_SORTS = [
        'title',
        'slug',
        'author',
        'download_count',
        'view_count',
        'is_featured',
        'is_public',
        'created_at',
        'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateTempleScriptureUseCase $createUseCase,
        private readonly GetAllTempleScriptureUseCase $getAllUseCase,
        private readonly GetTempleScriptureDetailUseCase $getDetailUseCase,
        private readonly UpdateTempleScriptureUseCase $updateUseCase,
        private readonly DeleteTempleScriptureUseCase $deleteUseCase,
        private readonly TempleScriptureService $service,
        private readonly TempleScriptureDataTableService $dataTableService,
        private readonly TempleScriptureMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(
            fn (TempleScriptureEntity $entity): TempleScriptureViewModel => TempleScriptureViewModel::fromEntity($entity)
        );

        return Inertia::render('admin/temple-scripture/index', [
            'scriptures' => $paginator,
            'stats' => $this->service->getStats(),
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.temple-scripture.index'),
                'create' => route('admin.temple-scripture.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-scripture/create', [
            'categories' => $this->service->getActiveCategoryOptions(),
            'urls' => [
                'index' => route('admin.temple-scripture.index'),
                'store' => route('admin.temple-scripture.store'),
            ],
        ]);
    }

    public function store(TempleScriptureRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStoreData($request, $request->validated());

        try {
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.temple-scripture.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $exception) {
            $this->mediaHelper->cleanupTempFiles($data);

            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->mediaHelper->cleanupTempFiles($data);
            $this->logError('Failed to store temple scripture', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedScripture($id, function (TempleScriptureEntity $entity) use ($id): Response {
            return Inertia::render('admin/temple-scripture/show', [
                'item' => TempleScriptureViewModel::fromEntity($entity),
                'categories' => $this->service->getActiveCategoryOptions($entity->getCategoryId()),
                'urls' => [
                    'index' => route('admin.temple-scripture.index'),
                    'update' => route('admin.temple-scripture.update', $id),
                    'deleteConfirmation' => route('admin.temple-scripture.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load temple scripture detail');
    }

    public function update(TempleScriptureRequest $request, int $id): RedirectResponse
    {
        $data = $this->mediaHelper->prepareUpdateData($request, $request->validated());

        try {
            $result = $this->updateUseCase->execute($id, $data);

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-scripture.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-scripture.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $this->mediaHelper->cleanupTempFiles($data);
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException|\InvalidArgumentException $exception) {
            $this->mediaHelper->cleanupTempFiles($data);
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            $this->mediaHelper->cleanupTempFiles($data);
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->mediaHelper->cleanupTempFiles($data);
            $this->logError('Failed to update temple scripture', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedScripture($id, function (TempleScriptureEntity $entity) use ($id): Response {
            return Inertia::render('admin/temple-scripture/delete', [
                'item' => TempleScriptureViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.temple-scripture.index'),
                    'delete' => route('admin.temple-scripture.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for temple scripture');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.temple-scripture.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete temple scripture', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  callable(TempleScriptureEntity): Response  $onLoaded
     */
    private function withLoadedScripture(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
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
     * @return array{search: ?string, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $requestedSortBy = $request->query('sort_by', 'updated_at');
        $requestedSortDir = $request->query('sort_dir', 'desc');
        $requestedPerPage = $request->query('per_page', '10');
        $requestedPage = $request->query('page', '1');

        $sortBy = is_string($requestedSortBy) && in_array($requestedSortBy, self::ALLOWED_SORTS, true)
            ? $requestedSortBy
            : 'updated_at';
        $sortDir = $requestedSortDir === 'asc' ? 'asc' : 'desc';

        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : 10;

        $page = is_numeric($requestedPage) ? max(1, (int) $requestedPage) : 1;

        return [
            'search' => $search,
            'sort_by' => $sortBy,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $page,
        ];
    }

    private function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->withInput()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.temple-scripture.index')
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function logError(string $message, \Throwable $exception, array $context = []): void
    {
        Log::error($message, [
            ...$context,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
