<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAbbot;

use App\Models\ExportTemplate;
use App\Models\Model;
use App\Models\Monastic;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\ExportTemplate\DynamicPdfExportService;
use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotDataTableService;
use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotMediaHelper;
use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use App\Modules\Admin\Application\UseCases\TempleAbbot\CreateTempleAbbotUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\DeleteTempleAbbotUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\GetAllTempleAbbotUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\GetTempleAbbotDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\UpdateTempleAbbotUseCase;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleAbbot\TempleAbbotRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleAbbot\TempleAbbotViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleAbbotController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const MONASTIC_SEARCH_LIMIT = 20;

    private const SORT_COLUMN_MAP = [
        'dharmaName' => 'dharma_name',
        'dharma_name' => 'dharma_name',
        'fullName' => 'full_name',
        'full_name' => 'full_name',
        'dateOfBirth' => 'date_of_birth',
        'date_of_birth' => 'date_of_birth',
        'tenure' => 'tenure',
        'tenureStartYear' => 'tenure_start_year',
        'tenure_start_year' => 'tenure_start_year',
        'isCurrent' => 'is_current',
        'is_current' => 'is_current',
        'isPublished' => 'is_published',
        'is_published' => 'is_published',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly CreateTempleAbbotUseCase $createTempleAbbotUseCase,
        private readonly GetAllTempleAbbotUseCase $getAllTempleAbbotUseCase,
        private readonly GetTempleAbbotDetailUseCase $getTempleAbbotDetailUseCase,
        private readonly UpdateTempleAbbotUseCase $updateTempleAbbotUseCase,
        private readonly DeleteTempleAbbotUseCase $deleteTempleAbbotUseCase,
        private readonly TempleAbbotService $service,
        private readonly TempleAbbotDataTableService $dataTableService,
        private readonly TempleAbbotMediaHelper $mediaHelper,
        private readonly DynamicPdfExportService $dynamicPdfExportService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllTempleAbbotUseCase->execute($filters);

        $paginator->through(
            fn (TempleAbbotEntity $entity): array => TempleAbbotViewModel::fromEntity($entity)->toArray()
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-abbot/index', [
            'abbots' => $paginator,
            'totalRecords' => $stats['total'],
            'totalCurrent' => $stats['current'],
            'totalHidden' => $stats['hidden'],
            'totalDeletedData' => $stats['deleted'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.temple-abbot.index'),
                'create' => route('admin.temple-abbot.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-abbot/create', [
            'monastics' => $this->queryMonasticOptions(),
            'urls' => [
                'index' => route('admin.temple-abbot.index'),
                'store' => route('admin.temple-abbot.store'),
                'searchMonastics' => route('admin.temple-abbot.monastics.search'),
            ],
        ]);
    }

    public function searchMonastics(Request $request): JsonResponse
    {
        $rawSearch = $request->query('search', '');
        $search = is_string($rawSearch) ? mb_substr(trim($rawSearch), 0, 100) : '';

        return response()->json([
            'data' => $this->queryMonasticOptions($search !== '' ? $search : null),
        ]);
    }

    public function store(TempleAbbotRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStorePayload($request);

        try {
            $templeAbbot = $this->createTempleAbbotUseCase->execute($data);

            return redirect()
                ->route('admin.temple-abbot.edit', ['id' => $templeAbbot->getId()])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store temple abbot', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function edit(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleAbbotDetailUseCase->execute($id);

            return Inertia::render('admin/temple-abbot/show', [
                'item' => TempleAbbotViewModel::fromEntity($entity)->toArray(),
                'monastics' => $this->queryMonasticOptions(selectedMonasticId: $entity->getMonasticId()),
                'urls' => [
                    'index' => route('admin.temple-abbot.index'),
                    'update' => route('admin.temple-abbot.update', ['id' => $id]),
                    'deleteConfirmation' => route('admin.temple-abbot.confirmDelete', ['id' => $id]),
                    'exportPdf' => route('admin.temple-abbot.export-pdf', ['id' => $id]),
                    'searchMonastics' => route('admin.temple-abbot.monastics.search'),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load temple abbot detail', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function update(TempleAbbotRequest $request, int $id): RedirectResponse
    {
        try {
            $existing = $this->getTempleAbbotDetailUseCase->execute($id);
            $data = $this->mediaHelper->prepareUpdateAvatarPayload($request, $existing->getAvatarAbbot());
            $result = $this->updateTempleAbbotUseCase->execute($id, $data);

            return $result->isDirty
                ? redirect()
                    ->route('admin.temple-abbot.edit', ['id' => $id])
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-abbot.edit', ['id' => $id])
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update temple abbot', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleAbbotDetailUseCase->execute($id);

            return Inertia::render('admin/temple-abbot/delete', [
                'item' => TempleAbbotViewModel::fromEntity($entity)->toArray(),
                'urls' => [
                    'index' => route('admin.temple-abbot.index'),
                    'delete' => route('admin.temple-abbot.delete', ['id' => $id]),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load delete confirmation for temple abbot', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleAbbotUseCase->execute($id);

            return redirect()
                ->route('admin.temple-abbot.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (ConcurrencyException) {
            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete temple abbot', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function exportPdf(int $id): mixed
    {
        try {
            $entity = $this->getTempleAbbotDetailUseCase->execute($id);
            $viewModel = TempleAbbotViewModel::fromEntity($entity);

            $templeInfo = TempleInfo::query()->first();

            $dateTime = Carbon::now()->format('dmYHis');
            $filename = sprintf('%s_%s.pdf', $viewModel->id, $dateTime);

            return $this->dynamicPdfExportService->renderAndDownload(
                modelCode: 'temple_abbots',
                data: [
                    'item' => $viewModel,
                    'templeInfo' => $templeInfo,
                ],
                fallbackView: 'pages.admin.temple-abbot.pdf',
                filename: $filename
            );
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }
    }

    public function editTemplate(): RedirectResponse
    {
        $model = Model::query()
            ->where('id', 'temple_abbots')
            ->orWhere('table_name', 'temple_abbots')
            ->first();

        if ($model) {
            $template = ExportTemplate::query()
                ->where('model_id', $model->id)
                ->where('is_active', true)
                ->first();

            if ($template) {
                return redirect()->route('admin.template-export.show', $template->id);
            }

            return redirect()->route('admin.template-export.list', ['model_id' => $model->id])->with([
                'type' => 'info',
                'message' => trans('admin.messages.info'),
            ]);
        }

        return redirect()->route('admin.template-export.list');
    }

    /**
     * @return list<array{
     *     value: string,
     *     label: string,
     *     prefill: array{
     *         dharma_name: string,
     *         full_name: string,
     *         han_nom_name: string,
     *         lineage_sect: string,
     *         teacher_name: string,
     *         education: string,
     *         ordination_year: int|null,
     *         date_of_death: int|null,
     *         note: string,
     *         avatar: string|null
     *     }
     * }>
     */
    private function queryMonasticOptions(?string $search = null, ?int $selectedMonasticId = null): array
    {
        $columns = [
            'id',
            'dharma_name',
            'full_name',
            'han_nom_name',
            'lineage_sect',
            'teacher_name',
            'education_level',
            'ordination_date',
            'date_of_death',
            'biography',
            'avatar',
        ];

        $query = Monastic::query()
            ->select($columns)
            ->where('is_published', true)
            ->orderBy('dharma_name');

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $search);
            $pattern = '%'.$escaped.'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(dharma_name) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(full_name) like LOWER(?)', [$pattern]);
            });
        }

        $monastics = $query->limit(self::MONASTIC_SEARCH_LIMIT)->get();

        if ($selectedMonasticId !== null && ! $monastics->contains('id', $selectedMonasticId)) {
            $selected = Monastic::query()
                ->select($columns)
                ->where('id', $selectedMonasticId)
                ->first();

            if ($selected !== null) {
                $monastics->prepend($selected);
            }
        }

        return $monastics
            ->map(static fn (Monastic $monastic): array => [
                'value' => (string) $monastic->id,
                'label' => trim(($monastic->dharma_name ?? '').($monastic->full_name ? ' ('.$monastic->full_name.')' : '')),
                'prefill' => [
                    'dharma_name' => (string) ($monastic->dharma_name ?? ''),
                    'full_name' => (string) ($monastic->full_name ?? ''),
                    'han_nom_name' => (string) ($monastic->han_nom_name ?? ''),
                    'lineage_sect' => (string) ($monastic->lineage_sect ?? ''),
                    'teacher_name' => (string) ($monastic->teacher_name ?? ''),
                    'education' => (string) ($monastic->education_level ?? ''),
                    'ordination_year' => $monastic->ordination_date ? (int) $monastic->ordination_date->format('Y') : null,
                    'date_of_death' => $monastic->date_of_death ? (int) $monastic->date_of_death : null,
                    'note' => (string) ($monastic->biography ?? ''),
                    'avatar' => $monastic->avatar,
                ],
            ])
            ->values()
            ->all();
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
            ->route('admin.temple-abbot.index')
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
