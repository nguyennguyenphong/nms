<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\DonationFund;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundDataTableService;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Application\UseCases\DonationFund\CreateDonationFundUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\DeleteDonationFundUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetAllDonationFundUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetDonationFundDetailUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\UpdateDonationFundUseCase;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\DonationFund\DonationFundRequest;
use App\Modules\Admin\Presentation\ViewModels\DonationFund\DonationFundViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Administrative Controller for managing Donation Funds.
 */
class DonationFundController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'fundName' => 'fund_name',
        'fund_name' => 'fund_name',
        'slug' => 'slug',
        'goalAmount' => 'goal_amount',
        'goal_amount' => 'goal_amount',
        'raisedAmount' => 'raised_amount',
        'raised_amount' => 'raised_amount',
        'startDate' => 'start_date',
        'start_date' => 'start_date',
        'endDate' => 'end_date',
        'end_date' => 'end_date',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const DB_TO_CAMEL_SORT = [
        'fund_name' => 'fundName',
        'slug' => 'slug',
        'goal_amount' => 'goalAmount',
        'raised_amount' => 'raisedAmount',
        'start_date' => 'startDate',
        'end_date' => 'endDate',
        'is_active' => 'isActive',
        'display_order' => 'displayOrder',
        'created_at' => 'createdAt',
        'updated_at' => 'updatedAt',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateDonationFundUseCase $createUseCase,
        private readonly GetAllDonationFundUseCase $getAllUseCase,
        private readonly GetDonationFundDetailUseCase $getDetailUseCase,
        private readonly UpdateDonationFundUseCase $updateUseCase,
        private readonly DeleteDonationFundUseCase $deleteUseCase,
        private readonly DonationFundService $service,
        private readonly DonationFundDataTableService $dataTableService,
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
            fn (DonationFundEntity $entity): DonationFundViewModel => DonationFundViewModel::fromEntity($entity)
        );

        return Inertia::render('admin/donation-fund/index', [
            'funds' => $paginator,
            'stats' => $this->service->getStats(),
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.donation-fund.index'),
                'create' => route('admin.donation-fund.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/donation-fund/create', [
            'urls' => [
                'index' => route('admin.donation-fund.index'),
                'store' => route('admin.donation-fund.store'),
            ],
        ]);
    }

    public function store(DonationFundRequest $request): RedirectResponse
    {
        try {
            $created = $this->createUseCase->execute($request->validated());

            return redirect()
                ->route('admin.donation-fund.detail', $created->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            return $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->logError('Failed to store donation fund', $e);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedFund($id, function (DonationFundEntity $entity) use ($id): Response {
            return Inertia::render('admin/donation-fund/show', [
                'item' => DonationFundViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.donation-fund.index'),
                    'update' => route('admin.donation-fund.update', $id),
                    'deleteConfirmation' => route('admin.donation-fund.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load donation fund detail');
    }

    public function update(DonationFundRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateUseCase->execute($id, $request->validated());

            return $result->isDirty
                ? redirect()
                    ->route('admin.donation-fund.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.donation-fund.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException|\InvalidArgumentException $e) {
            return $this->redirectBackWithError($e->getMessage());
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to update donation fund', $e, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedFund($id, function (DonationFundEntity $entity) use ($id): Response {
            return Inertia::render('admin/donation-fund/delete', [
                'item' => DonationFundViewModel::fromEntity($entity),
                'donations' => $this->service->getDeleteDependencies($entity->getId()),
                'urls' => [
                    'index' => route('admin.donation-fund.index'),
                    'delete' => route('admin.donation-fund.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for donation fund');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.donation-fund.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to delete donation fund', $e, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  callable(DonationFundEntity): Response  $onLoaded
     */
    private function withLoadedFund(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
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
        $requestedSortDir = $request->query('sortDir', $request->query('sort_dir', 'desc'));
        $requestedPerPage = $request->query('perPage', $request->query('per_page', '10'));
        $requestedPage = $request->query('page', '1');

        $hasValidSort = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? self::SORT_COLUMN_MAP[$requestedSortBy] : 'updated_at';
        $camelSortKey = self::DB_TO_CAMEL_SORT[$dbSortColumn] ?? 'updatedAt';

        $sortDir = $requestedSortDir === 'asc' ? 'asc' : 'desc';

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
            ->route('admin.donation-fund.index')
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
