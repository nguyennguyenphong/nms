<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScripture;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureDataTableService;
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
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple Scriptures.
 */
class TempleScriptureController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'author' => 'author',
        'downloadCount' => 'download_count',
        'download_count' => 'download_count',
        'viewCount' => 'view_count',
        'view_count' => 'view_count',
        'isFeatured' => 'is_featured',
        'is_featured' => 'is_featured',
        'isPublic' => 'is_public',
        'is_public' => 'is_public',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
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
            'sort_by' => $filters['sort_by'],
            'sort_dir' => $filters['sort_dir'],
            'per_page' => $filters['per_page'],
            'page' => $filters['page'],
        ]);

        $paginator->through(
            fn (TempleScriptureEntity $entity): TempleScriptureViewModel => TempleScriptureViewModel::fromEntity($entity)
        );

        return Inertia::render('admin/temple-scripture/index', [
            'scriptures' => $paginator,
            'stats' => $this->service->getStats(),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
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
        $data = $this->prepareStoreMediaData($request, $request->validated());

        try {
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.temple-scripture.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            $this->cleanupTempMedia($data);

            return $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->cleanupTempMedia($data);
            $this->logError('Failed to store temple scripture', $e);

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
        $data = $this->prepareUpdateMediaData($request, $request->validated());

        try {
            $result = $this->updateUseCase->execute($id, $data);

            return $result->isDirty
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
            $this->cleanupTempMedia($data);

            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException|\InvalidArgumentException $e) {
            $this->cleanupTempMedia($data);

            return $this->redirectBackWithError($e->getMessage());
        } catch (NotFoundException) {
            $this->cleanupTempMedia($data);

            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->cleanupTempMedia($data);
            $this->logError('Failed to update temple scripture', $e, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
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
        } catch (\Throwable $e) {
            $this->logError('Failed to delete temple scripture', $e, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareStoreMediaData(TempleScriptureRequest $request, array $data): array
    {
        if ($request->hasFile('pdf_url')) {
            $pdfFile = $request->file('pdf_url');
            $data['pdf_file_size'] = $pdfFile->getSize();
            $data['pdf_url'] = $pdfFile->store('temple-scripture/documents/temp', 'public');
        } else {
            $data['pdf_url'] = $this->sanitizeStringMedia($data['pdf_url'] ?? null);
        }

        if ($request->hasFile('epub_url')) {
            $data['epub_url'] = $request->file('epub_url')->store('temple-scripture/documents/temp', 'public');
        } else {
            $data['epub_url'] = $this->sanitizeStringMedia($data['epub_url'] ?? null);
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = MediaStorage::store($request->file('cover_image'), 'temple-scripture/images/temp');
        } else {
            $data['cover_image'] = $this->sanitizeStringMedia($data['cover_image'] ?? null);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareUpdateMediaData(TempleScriptureRequest $request, array $data): array
    {
        if ($request->hasFile('pdf_url')) {
            $pdfFile = $request->file('pdf_url');
            $data['pdf_file_size'] = $pdfFile->getSize();
            $data['pdf_url'] = $pdfFile->store('temple-scripture/documents/temp', 'public');
        } elseif ($request->boolean('remove_pdf_url')) {
            $data['pdf_url'] = '';
        } else {
            unset($data['pdf_url']);
        }

        if ($request->hasFile('epub_url')) {
            $data['epub_url'] = $request->file('epub_url')->store('temple-scripture/documents/temp', 'public');
        } elseif ($request->boolean('remove_epub_url')) {
            $data['epub_url'] = '';
        } else {
            unset($data['epub_url']);
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = MediaStorage::store($request->file('cover_image'), 'temple-scripture/images/temp');
        } elseif ($request->boolean('remove_cover_image')) {
            $data['cover_image'] = '';
        } else {
            unset($data['cover_image']);
        }

        return $data;
    }

    private function sanitizeStringMedia(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $scheme = parse_url($trimmed, PHP_URL_SCHEME);

        return in_array($scheme, ['http', 'https'], true) ? $trimmed : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function cleanupTempMedia(array $data): void
    {
        foreach (['cover_image', 'pdf_url', 'epub_url'] as $field) {
            $path = $data[$field] ?? null;
            if (is_string($path) && str_contains($path, 'temp')) {
                $relative = ltrim(str_replace('storage/', '', $path), '/');
                if ($relative !== '' && Storage::disk('public')->exists($relative)) {
                    Storage::disk('public')->delete($relative);
                }
            }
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
        } catch (\Throwable $e) {
            $this->logError($errorLogMessage, $e, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array{search: ?string, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $requestedSortDirection = $request->query('sortDir', $request->query('sort_dir', 'desc'));
        $requestedPerPage = $request->query('perPage', $request->query('per_page', '10'));
        $requestedPage = $request->query('page', '1');

        $hasValidSort = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? self::SORT_COLUMN_MAP[$requestedSortBy] : 'updated_at';
        $camelSortKey = $hasValidSort ? $requestedSortBy : 'updatedAt';
        $sortDir = $requestedSortDirection === 'asc' ? 'asc' : 'desc';

        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : 10;

        $page = is_numeric($requestedPage) ? max(1, (int) $requestedPage) : 1;

        return [
            'search' => $search,
            'sortBy' => $camelSortKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $dbSortColumn,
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
