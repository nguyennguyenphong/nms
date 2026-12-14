<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\DonationFund;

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
use App\Modules\Common\Presentation\Http\Controllers\Controller;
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

        $filters = $this->dataTableService->resolveFilters($request);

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
        } catch (BusinessException|\InvalidArgumentException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store donation fund', $exception);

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
        } catch (BusinessException|\InvalidArgumentException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update donation fund', $exception, ['id' => $id]);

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
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete donation fund', $exception, ['id' => $id]);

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
        } catch (\Throwable $exception) {
            $this->logError($errorLogMessage, $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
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
