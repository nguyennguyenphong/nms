<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\EmailSubscriber;

use App\Models\Buddhist;
use App\Models\EmailSubscriber as EmailSubscriberModel;
use App\Models\User;
use App\Modules\Admin\Application\Services\EmailSubscriber\EmailDigestService;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\CreateEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\DeleteEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\GetAllEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\GetEmailSubscriberDetailUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\UpdateEmailSubscriberUseCase;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use App\Modules\Admin\Domain\Enums\EmailSubscriberStatus;
use App\Modules\Admin\Domain\Enums\SubscriptionFrequency;
use App\Modules\Admin\Domain\Enums\SubscriptionType;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\EmailSubscriber\EmailSubscriberRequest;
use App\Modules\Admin\Presentation\ViewModels\EmailSubscriber\EmailSubscriberViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller for managing Email Subscribers.
 */
class EmailSubscriberController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const SEARCH_LIMIT = 20;

    private const SORT_COLUMN_MAP = [
        'email' => 'email',
        'name' => 'name',
        'phone' => 'phone',
        'subscriptionType' => 'subscription_type',
        'subscription_type' => 'subscription_type',
        'frequency' => 'frequency',
        'status' => 'status',
        'subscribedAt' => 'subscribed_at',
        'subscribed_at' => 'subscribed_at',
        'verifiedAt' => 'verified_at',
        'verified_at' => 'verified_at',
        'lastSentAt' => 'last_sent_at',
        'last_sent_at' => 'last_sent_at',
        'unsubscribedAt' => 'unsubscribed_at',
        'unsubscribed_at' => 'unsubscribed_at',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        protected readonly CreateEmailSubscriberUseCase $createUseCase,
        protected readonly GetAllEmailSubscriberUseCase $getAllUseCase,
        protected readonly GetEmailSubscriberDetailUseCase $getDetailUseCase,
        protected readonly UpdateEmailSubscriberUseCase $updateUseCase,
        protected readonly DeleteEmailSubscriberUseCase $deleteUseCase,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllUseCase->execute($filters);

        $paginator->through(
            fn (EmailSubscriberEntity $entity): array => EmailSubscriberViewModel::fromEntity($entity)->toArray()
        );

        $counts = $this->getAllUseCase->getCounts();

        return Inertia::render('admin/email-subscriber/index', [
            'subscribers' => $paginator,
            'totalRecords' => $counts['total'] ?? 0,
            'totalActive' => $counts['active'] ?? 0,
            'totalPending' => $counts['pending'] ?? 0,
            'totalUnsubscribed' => $counts['unsubscribed'] ?? 0,
            'totalDeleted' => $counts['deleted'] ?? 0,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.email-subscriber.index'),
                'create' => route('admin.email-subscriber.create'),
            ],
        ]);
    }

    public function searchUsers(Request $request): JsonResponse
    {
        $rawSearch = $request->query('search');
        $search = is_string($rawSearch) ? trim($rawSearch) : '';

        $rawSelected = $request->query('selectedUserId');
        $selectedUserId = is_numeric($rawSelected) ? (int) $rawSelected : null;

        return response()->json([
            'data' => $this->queryUserOptions(
                search: $search !== '' ? $search : null,
                selectedUserId: $selectedUserId,
            ),
        ]);
    }

    public function searchBuddhists(Request $request): JsonResponse
    {
        $rawSearch = $request->query('search');
        $search = is_string($rawSearch) ? trim($rawSearch) : '';

        $rawSelected = $request->query('selectedBuddhistId');
        $selectedBuddhistId = is_numeric($rawSelected) ? (int) $rawSelected : null;

        return response()->json([
            'data' => $this->queryBuddhistOptions(
                search: $search !== '' ? $search : null,
                selectedBuddhistId: $selectedBuddhistId,
            ),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/email-subscriber/create', [
            'users' => $this->queryUserOptions(),
            'buddhists' => $this->queryBuddhistOptions(),
            'subscriptionTypes' => SubscriptionType::toSelectOptions(),
            'subscriptionFrequencies' => SubscriptionFrequency::toSelectOptions(),
            'statuses' => EmailSubscriberStatus::toSelectOptions(),
            'urls' => [
                'index' => route('admin.email-subscriber.index'),
                'store' => route('admin.email-subscriber.store'),
                'searchUsers' => route('admin.email-subscriber.users.search'),
                'searchBuddhists' => route('admin.email-subscriber.buddhists.search'),
            ],
        ]);
    }

    public function store(EmailSubscriberRequest $request): RedirectResponse
    {
        try {
            $created = $this->createUseCase->execute($request->validated());

            return redirect()
                ->route('admin.email-subscriber.detail', ['id' => $created->getId()])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store email subscriber', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/email-subscriber/show', [
                'item' => EmailSubscriberViewModel::fromEntity($entity)->toArray(),
                'users' => $this->queryUserOptions(selectedUserId: $entity->getUserId()),
                'buddhists' => $this->queryBuddhistOptions(selectedBuddhistId: $entity->getBuddhistId()),
                'subscriptionTypes' => SubscriptionType::toSelectOptions(),
                'subscriptionFrequencies' => SubscriptionFrequency::toSelectOptions(),
                'statuses' => EmailSubscriberStatus::toSelectOptions(),
                'urls' => array_filter([
                    'index' => route('admin.email-subscriber.index'),
                    'update' => route('admin.email-subscriber.update', ['id' => $id]),
                    'previewDigest' => app()->isProduction() ? null : route('admin.email-subscriber.previewDigest', ['id' => $id]),
                    'sendDigest' => app()->isProduction() ? null : route('admin.email-subscriber.sendDigest', ['id' => $id]),
                    'deleteConfirmation' => route('admin.email-subscriber.confirmDelete', ['id' => $id]),
                    'searchUsers' => route('admin.email-subscriber.users.search'),
                    'searchBuddhists' => route('admin.email-subscriber.buddhists.search'),
                ], static fn (?string $url): bool => $url !== null),
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load email subscriber detail', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function update(EmailSubscriberRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateUseCase->execute($id, $request->validated());

            return redirect()
                ->route('admin.email-subscriber.detail', ['id' => $id])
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
            $this->logError('Failed to update email subscriber', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);

            return Inertia::render('admin/email-subscriber/delete', [
                'item' => EmailSubscriberViewModel::fromEntity($entity)->toArray(),
                'urls' => [
                    'index' => route('admin.email-subscriber.index'),
                    'delete' => route('admin.email-subscriber.delete', ['id' => $id]),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load delete confirmation for email subscriber', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.email-subscriber.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete email subscriber', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    /**
     * @return list<array{value: string, label: string, email: ?string, phone: ?string, name: ?string, buddhist_id: ?string, buddhist_label: ?string}>
     */
    private function queryUserOptions(?string $search = null, ?int $selectedUserId = null): array
    {
        $query = User::query()
            ->select(['id', 'username', 'email', 'phone'])
            ->orderBy('username');

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $search);
            $pattern = '%'.mb_strtolower($escaped).'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(username) like ?', [$pattern])
                    ->orWhereRaw('LOWER(email) like ?', [$pattern]);
            });
        }

        $users = $query->limit(self::SEARCH_LIMIT)->get();

        if ($selectedUserId !== null && ! $users->contains('id', $selectedUserId)) {
            $selectedUser = User::query()
                ->select(['id', 'username', 'email', 'phone'])
                ->where('id', $selectedUserId)
                ->first();

            if ($selectedUser !== null) {
                $users->prepend($selectedUser);
            }
        }

        $userIds = $users->pluck('id')->all();
        $buddhistsByUserId = $userIds !== []
            ? Buddhist::query()
                ->select(['id', 'user_id', 'full_name', 'dharma_name'])
                ->whereIn('user_id', $userIds)
                ->get()
                ->keyBy('user_id')
            : collect();

        return $users
            ->map(static function (User $user) use ($buddhistsByUserId): array {
                /** @var Buddhist|null $buddhist */
                $buddhist = $buddhistsByUserId->get($user->id);

                return [
                    'value' => (string) $user->id,
                    'label' => trim(($user->username ?? '').($user->email ? ' ('.$user->email.')' : '')),
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'name' => $buddhist?->full_name ?: $user->username,
                    'buddhist_id' => $buddhist !== null ? (string) $buddhist->id : null,
                    'buddhist_label' => $buddhist !== null
                        ? trim($buddhist->full_name.($buddhist->dharma_name ? ' ('.$buddhist->dharma_name.')' : ''))
                        : null,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function queryBuddhistOptions(?string $search = null, ?int $selectedBuddhistId = null): array
    {
        $query = Buddhist::query()
            ->select(['id', 'full_name', 'dharma_name'])
            ->orderBy('full_name');

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $search);
            $pattern = '%'.mb_strtolower($escaped).'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(full_name) like ?', [$pattern])
                    ->orWhereRaw('LOWER(dharma_name) like ?', [$pattern]);
            });
        }

        $buddhists = $query->limit(self::SEARCH_LIMIT)->get();

        if ($selectedBuddhistId !== null && ! $buddhists->contains('id', $selectedBuddhistId)) {
            $selectedBuddhist = Buddhist::query()
                ->select(['id', 'full_name', 'dharma_name'])
                ->where('id', $selectedBuddhistId)
                ->first();

            if ($selectedBuddhist !== null) {
                $buddhists->prepend($selectedBuddhist);
            }
        }

        return $buddhists
            ->map(static fn (Buddhist $buddhist): array => [
                'value' => (string) $buddhist->id,
                'label' => trim($buddhist->full_name.($buddhist->dharma_name ? ' ('.$buddhist->dharma_name.')' : '')),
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

    public function previewDigest(int $id, EmailDigestService $digestService): JsonResponse
    {
        if (app()->isProduction()) {
            abort(404);
        }

        $subscriber = EmailSubscriberModel::query()->whereKey($id)->first();
        if ($subscriber === null) {
            return response()->json([
                'message' => trans('admin.messages.notFound'),
            ], 404);
        }

        return response()->json([
            'data' => $digestService->previewDigestForSubscriber($subscriber, todayOnly: true),
        ]);
    }

    public function sendDigest(int $id, EmailDigestService $digestService): RedirectResponse
    {
        if (app()->isProduction()) {
            abort(404);
        }

        try {
            $subscriber = EmailSubscriberModel::query()->whereKey($id)->first();
            if ($subscriber === null) {
                return $this->redirectIndexWithError(trans('admin.messages.notFound'));
            }

            if ($subscriber->status === EmailSubscriberStatus::UNSUBSCRIBED->value || $subscriber->unsubscribed_at !== null) {
                return redirect()
                    ->route('admin.email-subscriber.detail', ['id' => $id])
                    ->with([
                        'type' => 'warning',
                        'message' => trans('admin.emailSubscriber.digestUnsubscribed'),
                    ]);
            }

            $sent = $digestService->sendDigestToSubscriber($subscriber, todayOnly: true);

            return redirect()
                ->route('admin.email-subscriber.detail', ['id' => $id])
                ->with([
                    'type' => $sent ? 'success' : 'error',
                    'message' => $sent
                        ? trans('admin.emailSubscriber.digestSent')
                        : trans('admin.emailSubscriber.digestFailed'),
                ]);
        } catch (\Throwable $exception) {
            $this->logError('Failed to send subscriber digest', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.email-subscriber.index')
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
