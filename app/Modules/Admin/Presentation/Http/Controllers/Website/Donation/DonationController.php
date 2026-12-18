<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Donation;

use App\Models\Buddhist;
use App\Models\CharityActivity;
use App\Models\DonationFund;
use App\Models\ExportTemplate;
use App\Models\Model;
use App\Models\TempleEvent;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\Donation\DonationDataTableService;
use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\Services\ExportTemplate\DynamicPdfExportService;
use App\Modules\Admin\Application\UseCases\Donation\CreateDonationUseCase;
use App\Modules\Admin\Application\UseCases\Donation\DeleteDonationUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetAllDonationUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetDonationDetailUseCase;
use App\Modules\Admin\Application\UseCases\Donation\UpdateDonationStatusUseCase;
use App\Modules\Admin\Application\UseCases\Donation\UpdateDonationUseCase;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use App\Modules\Admin\Domain\Enums\DonationPaymentMethod;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Donation\DonationRequest;
use App\Modules\Admin\Presentation\ViewModels\Donation\DonationViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Administrative Controller for managing Donations.
 */
class DonationController extends Controller
{
    public function __construct(
        private readonly CreateDonationUseCase $createUseCase,
        private readonly GetAllDonationUseCase $getAllUseCase,
        private readonly GetDonationDetailUseCase $getDetailUseCase,
        private readonly UpdateDonationUseCase $updateUseCase,
        private readonly DeleteDonationUseCase $deleteUseCase,
        private readonly UpdateDonationStatusUseCase $updateStatusUseCase,
        private readonly DynamicPdfExportService $dynamicPdfExportService,
        private readonly DonationService $service,
        private readonly DonationDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $this->ensureDefaultFundExists();

        $filters = $this->dataTableService->resolveFilters($request);

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(
            fn (DonationEntity $entity): DonationViewModel => DonationViewModel::fromEntity($entity)
        );

        return Inertia::render('admin/donation/index', [
            'donations' => $paginator,
            'stats' => $this->service->getStats(),
            'filters' => $filters,
            'filterOptions' => $this->getFilterOptions(),
            'urls' => [
                'index' => route('admin.donation.index'),
                'create' => route('admin.donation.create'),
                'editTemplate' => route('admin.donation.edit-template'),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->ensureDefaultFundExists();

        return Inertia::render('admin/donation/create', [
            ...$this->getFormOptions(),
            'urls' => [
                'index' => route('admin.donation.index'),
                'store' => route('admin.donation.store'),
            ],
        ]);
    }

    public function store(DonationRequest $request): RedirectResponse
    {
        try {
            $created = $this->createUseCase->execute($request->validated());

            return redirect()
                ->route('admin.donation.detail', $created->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store donation', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedDonation($id, function (DonationEntity $entity) use ($id): Response {
            $templeInfo = TempleInfo::query()->first(['name', 'address', 'phone', 'contact_person', 'logo']);

            return Inertia::render('admin/donation/show', [
                'item' => DonationViewModel::fromEntity($entity),
                'templeInfo' => $templeInfo ? [
                    'name' => (string) $templeInfo->name,
                    'address' => (string) ($templeInfo->address ?? ''),
                    'phone' => (string) ($templeInfo->phone ?? ''),
                    'contact_person' => (string) ($templeInfo->contact_person ?? ''),
                    'logo' => (string) ($templeInfo->logo ?? ''),
                ] : null,
                'pdfAssets' => [
                    'quanAmImageUrl' => $this->resolvePublicWebImage([
                        'assets/images/quan-am-bo-tat.png',
                    ]),
                    'templeLogoUrl' => $this->resolveTempleLogoWebUrl($templeInfo?->logo),
                ],
                ...$this->getFormOptions(),
                'urls' => [
                    'index' => route('admin.donation.index'),
                    'update' => route('admin.donation.update', $id),
                    'deleteConfirmation' => route('admin.donation.confirmDelete', $id),
                    'exportPdf' => route('admin.donation.export-pdf', $id),
                ],
            ]);
        }, 'Failed to load donation detail');
    }

    public function update(DonationRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateUseCase->execute($id, $request->validated());

            return $result->isDirty
                ? redirect()
                    ->route('admin.donation.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.donation.detail', $id)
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
            $this->logError('Failed to update donation', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', Rule::enum(DonationStatus::class)],
            'version' => 'nullable|integer|min:1',
        ]);

        try {
            $version = $request->filled('version') ? (int) $request->input('version') : null;
            $this->updateStatusUseCase->execute($id, (string) $request->input('status'), null, $version);

            return redirect()
                ->back()
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.updated'),
                ]);
        } catch (ConcurrencyException) {
            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update donation status', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedDonation($id, function (DonationEntity $entity) use ($id): Response {
            return Inertia::render('admin/donation/delete', [
                'item' => DonationViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.donation.index'),
                    'delete' => route('admin.donation.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for donation');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.donation.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete donation', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function exportPdf(int $id): mixed
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $item = DonationViewModel::fromEntity($entity);
            $templeInfo = TempleInfo::query()->first();

            $dateTime = Carbon::now()->format('dmYHis');
            $filename = sprintf('%s_%s.pdf', $item->id, $dateTime);

            return $this->dynamicPdfExportService->renderAndDownload(
                modelCode: 'donations',
                data: [
                    'item' => $item,
                    'templeInfo' => $templeInfo,
                    'quanAmImagePath' => $this->resolvePublicFilePath([
                        'assets/images/quan-am-bo-tat.png',
                        'assets/images/quan-am-bo-tat.jpg',
                        'assets/images/quan-am-bo-tat.jpeg',
                        'assets/images/quan-am-bo-tat.webp',
                    ]),
                    'templeLogoPath' => $this->resolveTempleLogoFilePath($templeInfo?->logo),
                ],
                fallbackView: 'pages.admin.donation.pdf',
                filename: $filename
            );
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to export donation PDF', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function editTemplate(): RedirectResponse
    {
        if (Schema::hasColumn('export_templates', 'model_id')) {
            $model = Model::query()
                ->where('table_name', 'donations')
                ->first();

            if ($model) {
                $template = ExportTemplate::query()
                    ->where('model_id', $model->id)
                    ->where('is_active', true)
                    ->first();

                return $template
                    ? redirect()->route('admin.template-export.show', $template->id)
                    : redirect()
                        ->route('admin.export-templates.index', ['model_id' => $model->id])
                        ->with([
                            'type' => 'info',
                            'message' => trans('admin.messages.selectExportTemplate'),
                        ]);
            }
        }

        return redirect()->route('admin.export-templates.index');
    }

    /**
     * @param  callable(DonationEntity): Response  $onLoaded
     */
    private function withLoadedDonation(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            return $onLoaded($this->getDetailUseCase->execute($id));
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError($errorLogMessage, $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, array<int, array{value: string, label: string}>>
     */
    private function getFilterOptions(): array
    {
        return [
            'funds' => DonationFund::query()
                ->where('is_active', true)
                ->orderBy('display_order', 'asc')
                ->get(['id', 'fund_name'])
                ->map(static fn (DonationFund $fund): array => [
                    'value' => (string) $fund->id,
                    'label' => (string) $fund->fund_name,
                ])
                ->all(),
            'statuses' => DonationStatus::toSelectOptions(),
            'paymentMethods' => DonationPaymentMethod::toSelectOptions(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function getFormOptions(): array
    {
        return [
            ...$this->getFilterOptions(),
            'funds' => DonationFund::query()
                ->orderBy('display_order', 'asc')
                ->get(['id', 'fund_name', 'is_active'])
                ->map(static fn (DonationFund $fund): array => [
                    'id' => (int) $fund->id,
                    'fund_name' => (string) $fund->fund_name,
                    'is_active' => (bool) $fund->is_active,
                ])
                ->all(),
            'buddhists' => Buddhist::query()
                ->with('user:id,phone,email')
                ->orderBy('full_name', 'asc')
                ->get(['id', 'user_id', 'full_name', 'dharma_name'])
                ->map(static fn (Buddhist $buddhist): array => [
                    'value' => (string) $buddhist->id,
                    'label' => trim($buddhist->full_name.($buddhist->dharma_name ? ' ('.$buddhist->dharma_name.')' : '')),
                    'name' => (string) $buddhist->full_name,
                    'phone' => (string) ($buddhist->user?->phone ?? ''),
                    'email' => (string) ($buddhist->user?->email ?? ''),
                ])
                ->all(),
            'events' => TempleEvent::query()
                ->where('status', 'published')
                ->orderBy('id', 'desc')
                ->get(['id', 'title'])
                ->map(static fn (TempleEvent $event): array => [
                    'value' => (string) $event->id,
                    'label' => (string) $event->title,
                ])
                ->all(),
            'charityActivities' => CharityActivity::query()
                ->orderBy('id', 'desc')
                ->get(['id', 'title'])
                ->map(static fn (CharityActivity $activity): array => [
                    'value' => (string) $activity->id,
                    'label' => (string) $activity->title,
                ])
                ->all(),
        ];
    }

    private function ensureDefaultFundExists(): void
    {
        if (DonationFund::query()->count() === 0) {
            DonationFund::create([
                'fund_name' => 'Quỹ Tam Bảo',
                'description' => 'Quỹ Tam Bảo chung của Chùa Long Khánh',
                'goal_amount' => 0,
                'raised_amount' => 0,
                'is_active' => true,
                'display_order' => 1,
            ]);
        }
    }

    /**
     * @param  list<string>  $candidates
     */
    private function resolvePublicFilePath(array $candidates): ?string
    {
        foreach ($candidates as $relativePath) {
            $fullPath = public_path($relativePath);
            if (is_file($fullPath)) {
                return $fullPath;
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $candidates
     */
    private function resolvePublicWebImage(array $candidates): ?string
    {
        foreach ($candidates as $relativePath) {
            if (is_file(public_path($relativePath))) {
                return '/'.ltrim($relativePath, '/');
            }
        }

        return null;
    }

    private function resolveTempleLogoFilePath(?string $logo): ?string
    {
        if (! empty($logo)) {
            $trimmed = ltrim($logo, '/');
            if (str_starts_with($trimmed, 'storage/')) {
                $storageFile = storage_path('app/public/'.substr($trimmed, strlen('storage/')));
                if (is_file($storageFile)) {
                    return $storageFile;
                }
            }
            if (is_file(public_path($trimmed))) {
                return public_path($trimmed);
            }
        }

        return $this->resolvePublicFilePath([
            'assets/images/logo.jpg',
            'assets/images/logo.png',
            'assets/images/logo.jpeg',
            'assets/images/logo.svg',
        ]);
    }

    private function resolveTempleLogoWebUrl(?string $logo): ?string
    {
        if (! empty($logo)) {
            return str_starts_with($logo, 'http') || str_starts_with($logo, '/')
                ? $logo
                : '/'.ltrim($logo, '/');
        }

        return $this->resolvePublicWebImage([
            'assets/images/logo.jpg',
            'assets/images/logo.png',
            'assets/images/logo.jpeg',
            'assets/images/logo.svg',
        ]);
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
            ->route('admin.donation.index')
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
