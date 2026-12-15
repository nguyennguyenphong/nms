<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Buddhist;

use App\Models\Buddhist as BuddhistModel;
use App\Models\TempleInfo;
use App\Models\User;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistMediaHelper;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Application\Services\ExportTemplate\DynamicPdfExportService;
use App\Modules\Admin\Application\UseCases\Buddhist\CreateBuddhistUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\DeleteBuddhistUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\GetAllBuddhistUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\GetBuddhistDetailUseCase;
use App\Modules\Admin\Application\UseCases\Buddhist\UpdateBuddhistUseCase;
use App\Modules\Admin\Domain\Entities\Buddhist as BuddhistEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Buddhist\BuddhistRequest;
use App\Modules\Admin\Presentation\ViewModels\Buddhist\BuddhistViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Controller for managing Buddhist profiles.
 */
class BuddhistController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const USER_SEARCH_LIMIT = 20;

    private const SORT_COLUMN_MAP = [
        'dharmaName' => 'dharma_name',
        'dharma_name' => 'dharma_name',
        'fullName' => 'full_name',
        'full_name' => 'full_name',
        'dateOfBirth' => 'date_of_birth',
        'date_of_birth' => 'date_of_birth',
        'refugeDate' => 'refuge_date',
        'refuge_date' => 'refuge_date',
        'memberStatus' => 'member_status',
        'member_status' => 'member_status',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly CreateBuddhistUseCase $createBuddhistUseCase,
        private readonly GetAllBuddhistUseCase $getAllBuddhistUseCase,
        private readonly GetBuddhistDetailUseCase $getBuddhistDetailUseCase,
        private readonly UpdateBuddhistUseCase $updateBuddhistUseCase,
        private readonly DeleteBuddhistUseCase $deleteBuddhistUseCase,
        private readonly BuddhistService $service,
        private readonly BuddhistMediaHelper $mediaHelper,
        private readonly DynamicPdfExportService $pdfExportService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllBuddhistUseCase->execute($filters);

        $paginator->through(
            fn (BuddhistEntity $entity): array => BuddhistViewModel::fromEntity($entity)->toArray()
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/buddhist/index', [
            'buddhists' => $paginator,
            'totalRecords' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalHidden' => $stats['hidden'],
            'totalDeleted' => $stats['deleted'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.buddhist.index'),
                'create' => route('admin.buddhist.create'),
            ],
        ]);
    }

    public function searchUsers(Request $request): JsonResponse
    {
        $rawSearch = $request->query('search');
        $search = is_string($rawSearch) ? trim($rawSearch) : '';

        $rawSelected = $request->query('selectedUserId');
        $selectedUserId = is_numeric($rawSelected) ? (int) $rawSelected : null;

        $rawExclude = $request->query('excludeBuddhistId');
        $excludeBuddhistId = is_numeric($rawExclude) ? (int) $rawExclude : null;

        return response()->json([
            'data' => $this->queryUserOptions(
                search: $search !== '' ? $search : null,
                selectedUserId: $selectedUserId,
                excludeBuddhistId: $excludeBuddhistId,
            ),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/buddhist/create', [
            'users' => $this->queryUserOptions(),
            'genders' => $this->getGenderOptions(),
            'urls' => [
                'index' => route('admin.buddhist.index'),
                'store' => route('admin.buddhist.store'),
                'searchUsers' => route('admin.buddhist.users.search'),
            ],
        ]);
    }

    public function store(BuddhistRequest $request): RedirectResponse
    {
        try {
            $created = $this->createBuddhistUseCase->execute($request->validated());

            return redirect()
                ->route('admin.buddhist.detail', ['id' => $created->getId()])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store buddhist profile', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getBuddhistDetailUseCase->execute($id);
            $templeInfo = TempleInfo::query()->first(['name', 'address', 'phone', 'contact_person', 'logo']);

            return Inertia::render('admin/buddhist/show', [
                'item' => BuddhistViewModel::fromEntity($entity)->toArray(),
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
                    'refugeCardBgUrl' => $this->resolvePublicWebImage([
                        'assets/images/refuge-card-bg.jpg',
                    ]),
                ],
                'users' => $this->queryUserOptions(
                    selectedUserId: $entity->getUserId(),
                    excludeBuddhistId: $entity->getId(),
                ),
                'genders' => $this->getGenderOptions(),
                'urls' => [
                    'index' => route('admin.buddhist.index'),
                    'update' => route('admin.buddhist.update', ['id' => $id]),
                    'exportRefugeCard' => route('admin.buddhist.exportRefugeCard', ['id' => $id]),
                    'deleteConfirmation' => route('admin.buddhist.confirmDelete', ['id' => $id]),
                    'searchUsers' => route('admin.buddhist.users.search'),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load buddhist detail', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function update(BuddhistRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateBuddhistUseCase->execute($id, $request->validated());

            return redirect()
                ->route('admin.buddhist.detail', ['id' => $id])
                ->with([
                    'type' => $result->isDirty ? 'success' : 'info',
                    'message' => $result->isDirty
                        ? trans('admin.messages.updated')
                        : trans('admin.messages.noChanges'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update buddhist profile', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function exportRefugeCard(Request $request, int $id): RedirectResponse|BinaryFileResponse
    {
        try {
            $entity = $this->getBuddhistDetailUseCase->execute($id);

            if (! $entity->getHasTakenRefuge() || $entity->getRefugeDate() === null) {
                return $this->redirectBackWithError(trans('admin.buddhist.exportRefugeCardMissingData'));
            }

            $templeInfo = TempleInfo::query()->first();
            $quanAmFile = $this->resolvePublicFilePath(['assets/images/quan-am-bo-tat.png']);
            $templeLogoFile = $this->resolveTempleLogoFilePath($templeInfo?->logo);
            $refugeCardBgFile = $this->resolvePublicFilePath(['assets/images/refuge-card-bg.jpg']);

            $pdf = $this->pdfExportService
                ->render('buddhists', [
                    'item' => $entity,
                    'templeInfo' => $templeInfo,
                    'quanAmImageSrc' => $this->toPdfImageDataUri($quanAmFile),
                    'templeLogoSrc' => $this->toPdfImageDataUri($templeLogoFile),
                    'refugeCardBgSrc' => $this->toPdfImageDataUri($refugeCardBgFile),
                ], 'pages.admin.buddhist.refuge-card-pdf')
                ->setPaper('A5', 'landscape');

            $actorId = auth('admin')->id();
            $storagePath = $this->mediaHelper->storeRefugeCardPdf(
                pdfBinary: $pdf->output(),
                buddhistId: $id,
                existingPath: $entity->getUrlQualification(),
                actorId: $actorId !== null ? (int) $actorId : null,
                fullName: $entity->getFullName(),
            );

            BuddhistModel::query()
                ->where('id', $id)
                ->update([
                    'url_qualification' => $storagePath,
                    'updated_by' => $actorId,
                    'updated_at' => now(),
                ]);

            if ($request->isMethod('get')) {
                $relativePath = ltrim(str_replace('storage/', '', $storagePath), '/');

                return response()->file(
                    Storage::disk('public')->path($relativePath),
                    [
                        'Content-Type' => 'application/pdf',
                        'Content-Disposition' => sprintf('inline; filename="the-quy-y-%d.pdf"', $id),
                        'Cache-Control' => 'no-store, no-cache, must-revalidate',
                    ]
                );
            }

            return redirect()
                ->route('admin.buddhist.detail', ['id' => $id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.buddhist.exportRefugeCardSuccess'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to export buddhist refuge card', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getBuddhistDetailUseCase->execute($id);

            return Inertia::render('admin/buddhist/delete', [
                'item' => BuddhistViewModel::fromEntity($entity)->toArray(),
                'urls' => [
                    'index' => route('admin.buddhist.index'),
                    'delete' => route('admin.buddhist.delete', ['id' => $id]),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load delete confirmation for buddhist', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteBuddhistUseCase->execute($id);

            return redirect()
                ->route('admin.buddhist.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete buddhist profile', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * Query a bounded page of user options for the linked-account combobox so large user tables stay fast.
     *
     * @return list<array{value: string, label: string, disabled?: bool}>
     */
    private function queryUserOptions(
        ?string $search = null,
        ?int $selectedUserId = null,
        ?int $excludeBuddhistId = null,
    ): array {
        $query = User::query()
            ->select(['id', 'username', 'email'])
            ->orderBy('username');

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $search);
            $pattern = '%'.mb_strtolower($escaped).'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(username) like ?', [$pattern])
                    ->orWhereRaw('LOWER(email) like ?', [$pattern]);
            });
        }

        $users = $query->limit(self::USER_SEARCH_LIMIT)->get();

        if ($selectedUserId !== null && ! $users->contains('id', $selectedUserId)) {
            $selectedUser = User::query()
                ->select(['id', 'username', 'email'])
                ->where('id', $selectedUserId)
                ->first();

            if ($selectedUser !== null) {
                $users->prepend($selectedUser);
            }
        }

        $userIds = $users->pluck('id')->all();
        $linkedUserIds = $userIds === []
            ? []
            : BuddhistModel::withTrashed()
                ->whereIn('user_id', $userIds)
                ->when(
                    $excludeBuddhistId !== null,
                    static fn ($q) => $q->where('id', '!=', $excludeBuddhistId),
                )
                ->pluck('user_id')
                ->all();

        $linkedLookup = array_flip(array_map('intval', $linkedUserIds));

        return $users
            ->map(static function (User $user) use ($linkedLookup): array {
                $id = (int) $user->id;
                $option = [
                    'value' => (string) $id,
                    'label' => trim(($user->username ?? '').($user->email ? ' ('.$user->email.')' : '')),
                ];

                if (isset($linkedLookup[$id])) {
                    $option['disabled'] = true;
                }

                return $option;
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function getGenderOptions(): array
    {
        return [
            ['value' => 'male', 'label' => trans('admin.buddhist.genders.male')],
            ['value' => 'female', 'label' => trans('admin.buddhist.genders.female')],
            ['value' => 'other', 'label' => trans('admin.buddhist.genders.other')],
        ];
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
        $sortByKey = is_string($requestedSortBy) && array_key_exists($requestedSortBy, self::SORT_COLUMN_MAP)
            ? $requestedSortBy
            : 'updatedAt';
        $sortColumn = self::SORT_COLUMN_MAP[$sortByKey];

        $requestedSortDir = $request->query('sortDir', $request->query('sort_dir', 'desc'));
        $sortDir = $requestedSortDir === 'asc' ? 'asc' : 'desc';

        $requestedPerPage = (int) $request->query('perPage', $request->query('per_page', 10));
        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? $requestedPerPage
            : 10;

        $page = max(1, (int) $request->query('page', 1));

        return [
            'search' => $search,
            'sortBy' => $sortByKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $sortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $page,
        ];
    }

    private function resolvePublicWebImage(array $relativePaths): ?string
    {
        foreach ($relativePaths as $path) {
            if (is_file(public_path($path))) {
                return '/'.ltrim($path, '/');
            }
        }

        return null;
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

    /**
     * @param  list<string>  $relativePaths
     */
    private function resolvePublicFilePath(array $relativePaths): ?string
    {
        foreach ($relativePaths as $path) {
            $full = public_path($path);
            if (is_file($full)) {
                return $full;
            }
        }

        return null;
    }

    private function resolveTempleLogoFilePath(?string $logo): ?string
    {
        if (! empty($logo)) {
            $trimmed = ltrim($logo, '/');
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

    private function toPdfImageDataUri(?string $filePath): ?string
    {
        if ($filePath === null || ! is_file($filePath)) {
            return null;
        }

        $mime = mime_content_type($filePath) ?: 'image/png';
        $content = file_get_contents($filePath);

        return $content !== false
            ? 'data:'.$mime.';base64,'.base64_encode($content)
            : null;
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.buddhist.index')
            ->with([
                'type' => 'error',
                'message' => $message,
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
