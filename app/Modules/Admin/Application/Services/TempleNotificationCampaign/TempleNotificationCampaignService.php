<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationCampaign;

use App\Models\EmailSubscriber;
use App\Models\TempleNotificationCampaign as TempleNotificationCampaignModel;
use App\Models\TempleNotificationLog;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCampaignRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Class TempleNotificationCampaignService
 *
 * Handles core domain business logic and transactions for Temple Notification Campaigns.
 */
class TempleNotificationCampaignService extends BaseService
{
    /**
     * TempleNotificationCampaignService constructor.
     */
    public function __construct(
        protected TempleNotificationCampaignRepositoryInterface $repository
    ) {}

    /**
     * Get all campaigns as domain entities.
     *
     * @return array<int, TempleNotificationCampaignEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * Get paginated campaign records based on filter parameters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Create a new campaign record.
     */
    public function create(TempleNotificationCampaignDTO $dto): TempleNotificationCampaignEntity
    {
        return $this->transaction(function () use ($dto) {
            $id = ! empty($dto->id) ? $dto->id : null;

            $slug = ! empty($dto->slug) ? Str::slug($dto->slug) : null;

            $entity = TempleNotificationCampaignEntity::create(
                notificationCategoryId: $dto->notificationCategoryId,
                templateId: $dto->templateId,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                channel: $dto->channel,
                targetType: $dto->targetType,
                segmentFilter: $dto->segmentFilter,
                scheduleType: $dto->scheduleType,
                scheduledAt: $dto->scheduledAt,
                recurrencePattern: $dto->recurrencePattern,
                status: $dto->status,
                createdBy: $dto->createdBy ? (int) $dto->createdBy : null,
                updatedBy: $dto->updatedBy ? (int) $dto->updatedBy : null
            );

            return $this->repository->create($entity);
        });
    }

    /**
     * Find a campaign domain entity by ID.
     */
    public function findById(int $id): TempleNotificationCampaignEntity
    {
        return $this->repository->findById($id);
    }

    /**
     * Update an existing campaign.
     *
     * @throws NotFoundException
     */
    public function update(TempleNotificationCampaignDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto) {
            $existingModel = $this->repository->findById($dto->id);

            if (! $existingModel) {
                throw new NotFoundException('Not found temple notification campaign by '.$dto->id);
            }

            $nameChanged = trim($existingModel->getTitle()) !== trim($dto->title);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existingModel->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($nameChanged || empty($dto->slug)) {
                $modelInstance = TempleNotificationCampaignModel::where('id', $dto->id)->first();
                if ($modelInstance) {
                    $slug = generateSlug($modelInstance, $dto->title);
                } else {
                    $slug = Str::slug($dto->title);
                }
            } else {
                $slug = $existingModel->getSlug();
            }

            if (! $this->hasChanges($existingModel, $dto, $slug)) {
                return new UpdateResult($existingModel, false);
            }

            $entity = TempleNotificationCampaignEntity::update(
                id: $existingModel->getId(),
                notificationCategoryId: $dto->notificationCategoryId,
                templateId: $dto->templateId,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                channel: $dto->channel,
                targetType: $dto->targetType,
                segmentFilter: $dto->segmentFilter,
                scheduleType: $dto->scheduleType,
                scheduledAt: $dto->scheduledAt,
                recurrencePattern: $dto->recurrencePattern,
                status: $dto->status,
                version: $dto->version,
                updatedBy: $dto->updatedBy ? (int) $dto->updatedBy : null
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a campaign by code inside a database transaction.
     */
    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id) {
            $campaign = $this->repository->findById($id);

            TempleNotificationLog::query()
                ->where('campaign_id', $campaign->getId())
                ->delete();

            return $this->repository->delete($id);
        });
    }

    /**
     * Get the total count of active campaigns.
     */
    public function getTotalCampaigns(): int
    {
        return $this->repository->getTotalCampaigns();
    }

    /**
     * Get the total count of soft-deleted campaigns.
     */
    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    /**
     * Get the total count of draft campaigns.
     */
    public function getTotalDraftData(): int
    {
        return $this->repository->getTotalDraftData();
    }

    /**
     * @return array{total: int, draft: int, scheduled: int, completed: int, deleted: int}
     */
    public function getStats(): array
    {
        return $this->repository->getStats();
    }

    /**
     * Scan and dispatch all due scheduled and recurring campaigns.
     *
     * @return array{processed: int, logs_created: int}
     */
    public function dispatchDueCampaigns(?Carbon $now = null): array
    {
        $currentTime = $now ?? now();
        $processedCount = 0;
        $totalLogsCreated = 0;

        $immediateCampaigns = TempleNotificationCampaignModel::query()
            ->where('schedule_type', 'immediate')
            ->where('status', 'scheduled')
            ->get();

        foreach ($immediateCampaigns as $campaign) {
            $logsCount = $this->executeCampaignDispatch($campaign, $currentTime, true);
            if ($logsCount !== null) {
                $processedCount++;
                $totalLogsCreated += $logsCount;
            }
        }

        $scheduledCampaigns = TempleNotificationCampaignModel::query()
            ->pendingCronTrigger()
            ->get();

        foreach ($scheduledCampaigns as $campaign) {
            if ($campaign->isScheduledDue($currentTime)) {
                $logsCount = $this->executeCampaignDispatch($campaign, $currentTime, true);
                if ($logsCount === null) {
                    continue;
                }

                $processedCount++;
                $totalLogsCreated += $logsCount;
            }
        }

        // 2. Fetch active recurring campaigns due today
        $recurringCampaigns = TempleNotificationCampaignModel::query()
            ->recurringActive()
            ->get();

        foreach ($recurringCampaigns as $campaign) {
            if ($campaign->isRecurringDueToday($currentTime)) {
                $logsCount = $this->executeCampaignDispatch($campaign, $currentTime, true);
                if ($logsCount === null) {
                    continue;
                }

                $processedCount++;
                $totalLogsCreated += $logsCount;
            }
        }

        return [
            'processed' => $processedCount,
            'logs_created' => $totalLogsCreated,
        ];
    }

    /**
     * Dispatch a single campaign by code manually or from worker trigger.
     *
     * @return int Number of notification logs generated
     *
     * @throws NotFoundException
     */
    public function dispatchCampaignByCode(int $id): int
    {
        $campaign = TempleNotificationCampaignModel::query()->where('id', $id)->first();

        if ($campaign === null) {
            throw new NotFoundException('TempleNotificationCampaign not found with ID: '.$id);
        }

        return $this->executeCampaignDispatch($campaign, now(), false) ?? 0;
    }

    /**
     * Execute atomic sending and logging transaction for a given campaign.
     */
    protected function executeCampaignDispatch(
        TempleNotificationCampaignModel $campaign,
        Carbon $currentTime,
        bool $onlyIfDue
    ): ?int {
        return $this->transaction(function () use ($campaign, $currentTime, $onlyIfDue) {
            $lockedCampaign = TempleNotificationCampaignModel::query()
                ->whereKey($campaign->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($onlyIfDue) {
                $isDue = match ($lockedCampaign->schedule_type) {
                    'immediate' => $lockedCampaign->status === 'scheduled',
                    'recurring' => $lockedCampaign->isRecurringDueToday($currentTime),
                    'scheduled' => $lockedCampaign->isScheduledDue($currentTime),
                    default => false,
                };

                if (! $isDue) {
                    return null;
                }
            }

            $lockedCampaign->status = 'sending';
            $lockedCampaign->save();

            $logsCount = 0;
            $sentAt = now();
            $this->resolveRecipients($lockedCampaign)->chunkById(500, function (Collection $subscribers) use (
                $lockedCampaign,
                $sentAt,
                &$logsCount
            ): void {
                $logRows = [];
                $subscriberIds = [];

                foreach ($subscribers as $subscriber) {
                    $logRows[] = [
                        'campaign_id' => $lockedCampaign->id,
                        'subscriber_id' => $subscriber->id,
                        'recipient_email' => $subscriber->email,
                        'recipient_phone' => $subscriber->phone,
                        'channel' => $lockedCampaign->channel,
                        'status' => 'sent',
                        'subject' => $lockedCampaign->title,
                        'content' => $lockedCampaign->description ?? $lockedCampaign->title,
                        'sent_at' => $sentAt,
                        'delivered_at' => $sentAt,
                        'created_at' => $sentAt,
                        'updated_at' => $sentAt,
                    ];
                    $subscriberIds[] = $subscriber->id;
                }

                if ($logRows !== []) {
                    TempleNotificationLog::query()->insert($logRows);
                    EmailSubscriber::query()
                        ->whereIn('id', $subscriberIds)
                        ->update([
                            'last_sent_at' => $sentAt,
                            'updated_at' => $sentAt,
                        ]);
                    $logsCount += count($logRows);
                }
            });

            $lockedCampaign->recipient_count = $logsCount;
            $lockedCampaign->sent_count = $logsCount;
            $lockedCampaign->delivered_count = $logsCount;
            $lockedCampaign->sent_at = $sentAt;
            $lockedCampaign->status = $lockedCampaign->schedule_type === 'recurring' ? 'scheduled' : 'completed';
            $lockedCampaign->save();

            return $logsCount;
        });
    }

    /**
     * Resolve only active, opted-in subscribers that belong to the selected audience.
     *
     * @return Builder<EmailSubscriber>
     */
    private function resolveRecipients(TempleNotificationCampaignModel $campaign): Builder
    {
        $recipients = EmailSubscriber::query()
            ->where('status', 'subscribed')
            ->whereNull('unsubscribed_at');

        return match ($campaign->target_type) {
            'none' => $recipients->whereKey([]),
            'all_subscribers' => $recipients,
            'all_buddhists' => $this->constrainBuddhistProfiles($recipients, true),
            'all_event_subscribers' => $recipients->where('subscription_type', 'events'),
            'all_admins' => $recipients->whereHas('user', function (Builder $users): void {
                $users->where('is_active', true)
                    ->whereHas('roles', function (Builder $roles): void {
                        $roles->where('role.is_active', true)
                            ->where('role_user.is_active', true)
                            ->whereNull('role_user.deleted_at')
                            ->whereIn('role.role_name', ['admin', 'superadmin']);
                    });
            }),
            'segment' => $this->applySegmentFilters($recipients, $campaign->segment_filter),
            default => $recipients->whereRaw('1 = 0'),
        };
    }

    /**
     * Apply the supported subscriber filters for a custom segment.
     *
     * @param  Builder<EmailSubscriber>  $recipients
     * @param  array<string, mixed>|null  $filters
     * @return Builder<EmailSubscriber>
     */
    private function applySegmentFilters(Builder $recipients, ?array $filters): Builder
    {
        if (! $this->isValidSegmentFilter($filters)) {
            return $recipients->whereRaw('1 = 0');
        }

        /** @var array<string, mixed> $filters */
        return $recipients
            ->when(
                isset($filters['subscription_type']),
                fn (Builder $query) => $query->where('subscription_type', $filters['subscription_type'])
            )
            ->when(
                isset($filters['frequency']),
                fn (Builder $query) => $query->where('frequency', $filters['frequency'])
            )
            ->when(
                array_key_exists('buddhist_only', $filters) && filter_var($filters['buddhist_only'], FILTER_VALIDATE_BOOLEAN),
                fn (Builder $query) => $this->constrainBuddhistProfiles($query, true)
            )
            ->when(
                array_key_exists('buddhist_only', $filters) && ! filter_var($filters['buddhist_only'], FILTER_VALIDATE_BOOLEAN),
                fn (Builder $query) => $this->constrainBuddhistProfiles($query, false)
            );
    }

    /**
     * @param  array<string, mixed>|null  $filters
     */
    private function isValidSegmentFilter(?array $filters): bool
    {
        $allowedFilters = ['subscription_type', 'frequency', 'buddhist_only'];
        if (
            $filters === null
            || $filters === []
            || array_diff(array_keys($filters), $allowedFilters) !== []
            || array_filter($filters, fn (mixed $filter) => $filter !== null && $filter !== '') === []
            || (isset($filters['subscription_type']) && ! in_array($filters['subscription_type'], ['all', 'events', 'weekly'], true))
            || (isset($filters['frequency']) && ! in_array($filters['frequency'], ['daily', 'weekly', 'monthly'], true))
        ) {
            return false;
        }

        if (array_key_exists('buddhist_only', $filters)) {
            if ($filters['buddhist_only'] === null || $filters['buddhist_only'] === '') {
                return false;
            }

            if (filter_var($filters['buddhist_only'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === null) {
                return false;
            }
        }

        return true;
    }

    /**
     * Include or exclude subscribers linked to active Buddhist profiles.
     *
     * @param  Builder<EmailSubscriber>  $recipients
     * @return Builder<EmailSubscriber>
     */
    private function constrainBuddhistProfiles(Builder $recipients, bool $include): Builder
    {
        $profileConstraint = fn (Builder $profiles) => $profiles->where('member_status', true);

        return $include
            ? $recipients->whereHas('buddhist', $profileConstraint)
            : $recipients->whereDoesntHave('buddhist', $profileConstraint);
    }

    /**
     * Determine if any campaign attributes have changed compared to DTO inputs.
     */
    private function hasChanges(TempleNotificationCampaignEntity $entity, TempleNotificationCampaignDTO $dto, ?string $slug): bool
    {
        return trim($entity->getTitle()) !== trim($dto->title)
            || trim((string) $entity->getSlug()) !== trim((string) $slug)
            || $entity->getNotificationCategoryId() !== $dto->notificationCategoryId
            || $entity->getTemplateId() !== $dto->templateId
            || trim((string) $entity->getDescription()) !== trim((string) $dto->description)
            || $entity->getChannel() !== $dto->channel
            || $entity->getTargetType() !== $dto->targetType
            || $entity->getSegmentFilter() !== $dto->segmentFilter
            || $entity->getScheduleType() !== $dto->scheduleType
            || ! $this->datesEqual($entity->getScheduledAtCarbon(), $dto->scheduledAt)
            || $entity->getRecurrencePattern() !== $dto->recurrencePattern
            || $entity->getStatus() !== $dto->status;
    }

    private function datesEqual(?Carbon $left, ?Carbon $right): bool
    {
        if ($left === null || $right === null) {
            return $left === null && $right === null;
        }

        return $left->equalTo($right);
    }
}
