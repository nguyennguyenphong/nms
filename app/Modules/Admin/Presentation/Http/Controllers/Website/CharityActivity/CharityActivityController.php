<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\CharityActivity;

use App\Models\DonationFund;
use App\Models\ExportTemplate;
use App\Models\Model as ModelRegistry;
use App\Models\TempleInfo;
use App\Models\TempleTag;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityDataTableService;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityMediaHelper;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Application\Services\ExportTemplate\DynamicPdfExportService;
use App\Modules\Admin\Application\UseCases\CharityActivity\CreateCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\DeleteCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\GetAllCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\GetCharityActivityDetailUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\UpdateCharityActivityStatusUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\UpdateCharityActivityUseCase;
use App\Modules\Admin\Domain\Enums\CharityActivityStatus;
use App\Modules\Admin\Domain\Enums\CharityActivityType;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\CharityActivity\CharityActivityRequest;
use App\Modules\Admin\Presentation\ViewModels\CharityActivity\CharityActivityViewModel;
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
 * Controller handling web operations for Charity Activity management.
 */
class CharityActivityController extends Controller
{
    public function __construct(
        private readonly CreateCharityActivityUseCase $createUseCase,
        private readonly GetAllCharityActivityUseCase $getAllUseCase,
        private readonly GetCharityActivityDetailUseCase $getDetailUseCase,
        private readonly UpdateCharityActivityUseCase $updateUseCase,
        private readonly UpdateCharityActivityStatusUseCase $updateStatusUseCase,
        private readonly DeleteCharityActivityUseCase $deleteUseCase,
        private readonly DynamicPdfExportService $dynamicPdfExportService,
        private readonly CharityActivityService $service,
        private readonly CharityActivityDataTableService $dataTableService,
        private readonly CharityActivityMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->dataTableService->resolveFilters($request);
        $paginator = $this->getAllUseCase->execute($filters);
        $activities = $paginator->through(fn ($entity) => CharityActivityViewModel::fromEntity($entity));
        $stats = $this->service->getStats();

        return Inertia::render('admin/charity-activity/index', [
            'activities' => $activities,
            'totalActivities' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalDeleted' => $stats['deleted'],
            'totalHidden' => $stats['hidden'],
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.charity-activity.index'),
                'create' => route('admin.charity-activity.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/charity-activity/create', [
            'funds' => $this->getFundSelectOptions(),
            'activityTypes' => CharityActivityType::toSelectOptions(),
            'activityStatuses' => CharityActivityStatus::toSelectOptions(),
            'availableTags' => $this->getAvailableTags(),
            'urls' => [
                'index' => route('admin.charity-activity.index'),
                'store' => route('admin.charity-activity.store'),
            ],
        ]);
    }

    public function store(CharityActivityRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStorePayload($request);

        try {
            $activity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.charity-activity.detail', $activity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store charity activity', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/charity-activity/show', [
                'item' => CharityActivityViewModel::fromEntity($entity),
                'funds' => $this->getFundSelectOptions($entity->getFundId()),
                'activityTypes' => CharityActivityType::toSelectOptions(),
                'activityStatuses' => CharityActivityStatus::toSelectOptions(),
                'availableTags' => $this->getAvailableTags(),
                'urls' => [
                    'index' => route('admin.charity-activity.index'),
                    'update' => route('admin.charity-activity.update', $id),
                    'deleteConfirmation' => route('admin.charity-activity.confirmDelete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load charity activity detail', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function edit(int $id): Response|RedirectResponse
    {
        return $this->detail($id);
    }

    public function update(CharityActivityRequest $request, int $id): RedirectResponse
    {
        $existing = null;
        try {
            $existing = $this->getDetailUseCase->execute($id);
        } catch (\Throwable) {
            // Handled downstream by updateUseCase if not found
        }

        $data = $this->mediaHelper->prepareUpdatePayload(
            $request,
            $existing?->getThumbnail(),
            $existing?->getBanner(),
        );

        try {
            $result = $this->updateUseCase->execute($id, $data);

            return $result->isDirty
                ? redirect()
                    ->route('admin.charity-activity.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.charity-activity.detail', $id)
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
            $this->logError('Failed to update charity activity', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', Rule::enum(CharityActivityStatus::class)],
            'version' => 'nullable|integer|min:1',
        ]);

        try {
            $version = $request->filled('version') ? (int) $request->input('version') : null;
            $actorId = $request->user()?->getAuthIdentifier();
            $this->updateStatusUseCase->execute(
                $id,
                (string) $request->input('status'),
                $actorId !== null ? (int) $actorId : null,
                $version
            );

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
            $this->logError('Failed to update charity activity status', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/charity-activity/delete', [
                'item' => CharityActivityViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.charity-activity.index'),
                    'delete' => route('admin.charity-activity.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load delete confirmation for charity activity', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.charity-activity.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete charity activity', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function exportPdf(int $id): mixed
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = CharityActivityViewModel::fromEntity($entity);
            $templeInfo = TempleInfo::query()->first();

            $dateTime = Carbon::now()->format('dmYHis');
            $filename = sprintf('%s_%s.pdf', $viewModel->id, $dateTime);

            return $this->dynamicPdfExportService->renderAndDownload(
                modelCode: 'charity_activities',
                data: [
                    'item' => $viewModel,
                    'templeInfo' => $templeInfo,
                ],
                fallbackView: 'pages.admin.charity-activity.pdf',
                filename: $filename
            );
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to export charity activity PDF', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function editTemplate(): RedirectResponse
    {
        if (Schema::hasColumn('export_templates', 'model_id')) {
            $model = ModelRegistry::query()
                ->where('table_name', 'charity_activities')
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
     * @return list<array{value: string, label: string}>
     */
    private function getFundSelectOptions(?int $currentFundId = null): array
    {
        return DonationFund::query()
            ->where(function ($query) use ($currentFundId): void {
                $query->where('is_active', true);
                if ($currentFundId !== null) {
                    $query->orWhere('id', $currentFundId);
                }
            })
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get(['id', 'fund_name', 'is_active'])
            ->map(static fn (DonationFund $fund): array => [
                'value' => (string) $fund->id,
                'label' => $fund->fund_name.(! $fund->is_active ? ' (Đang ẩn)' : ''),
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, name: string, slug: string}>
     */
    private function getAvailableTags(): array
    {
        return TempleTag::query()
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'slug'])
            ->map(static fn (TempleTag $tag): array => [
                'id' => (int) $tag->id,
                'name' => (string) $tag->name,
                'slug' => (string) $tag->slug,
            ])
            ->values()
            ->all();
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
            ->route('admin.charity-activity.index')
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
