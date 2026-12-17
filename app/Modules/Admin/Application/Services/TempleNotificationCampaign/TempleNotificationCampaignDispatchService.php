<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationCampaign;

use App\Models\EmailSubscriber;
use App\Models\TempleNotificationCampaign as TempleNotificationCampaignModel;
use App\Models\TempleNotificationLog;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Application\Services\EmailSubscriber\EmailDigestService;
use App\Modules\Admin\Domain\Enums\EmailSubscriberStatus;
use App\Modules\Admin\Domain\Enums\SubscriptionType;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Mail\CampaignNotificationMail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class TempleNotificationCampaignDispatchService extends BaseService
{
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
    public function executeCampaignDispatch(
        TempleNotificationCampaignModel $campaign,
        Carbon $currentTime,
        bool $onlyIfDue
    ): ?int {
        return $this->transaction(function () use ($campaign, $currentTime, $onlyIfDue): ?int {
            $lockedCampaign = TempleNotificationCampaignModel::query()
                ->whereKey($campaign->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($onlyIfDue && ! $this->isCampaignDue($lockedCampaign, $currentTime)) {
                return null;
            }

            $lockedCampaign->status = 'sending';
            $lockedCampaign->save();

            $logsCount = 0;
            $sentCount = 0;
            $sentAt = now();
            $templeInfo = app(EmailDigestService::class)->resolveTempleInfo();
            $lockedCampaign->loadMissing('template');

            $this->resolveRecipients($lockedCampaign)->chunkById(
                500,
                function (Collection $subscribers) use (
                    $lockedCampaign,
                    $sentAt,
                    $templeInfo,
                    &$logsCount,
                    &$sentCount
                ): void {
                    $this->processSubscriberChunk(
                        subscribers: $subscribers,
                        campaign: $lockedCampaign,
                        sentAt: $sentAt,
                        templeInfo: $templeInfo,
                        logsCount: $logsCount,
                        sentCount: $sentCount,
                    );
                }
            );

            $this->finalizeCampaignDispatch($lockedCampaign, $sentAt, $logsCount, $sentCount);

            return $logsCount;
        });
    }

    private function isCampaignDue(TempleNotificationCampaignModel $campaign, Carbon $currentTime): bool
    {
        return match ($campaign->schedule_type) {
            'immediate' => $campaign->status === 'scheduled',
            'recurring' => $campaign->isRecurringDueToday($currentTime),
            'scheduled' => $campaign->isScheduledDue($currentTime),
            default => false,
        };
    }

    /**
     * @param  array<string, mixed>  $templeInfo
     */
    private function processSubscriberChunk(
        Collection $subscribers,
        TempleNotificationCampaignModel $campaign,
        Carbon $sentAt,
        array $templeInfo,
        int &$logsCount,
        int &$sentCount,
    ): void {
        $logRows = [];
        $subscriberIds = [];
        $subjectLine = $campaign->template?->subject ?: $campaign->title;
        $htmlBody = (string) ($campaign->description ?: ($campaign->template?->content ?? $campaign->title));

        foreach ($subscribers as $subscriber) {
            [$status, $errorMessage] = $this->dispatchToSubscriber(
                subscriber: $subscriber,
                campaign: $campaign,
                subjectLine: $subjectLine,
                htmlBody: $htmlBody,
                templeInfo: $templeInfo,
            );

            $logRows[] = $this->buildNotificationLogRow(
                subscriber: $subscriber,
                campaign: $campaign,
                subjectLine: $subjectLine,
                htmlBody: $htmlBody,
                status: $status,
                errorMessage: $errorMessage,
                sentAt: $sentAt,
            );

            if ($status === 'sent') {
                $subscriberIds[] = $subscriber->id;
                $sentCount++;
            }
        }

        $this->persistChunkResults($logRows, $subscriberIds, $sentAt, $logsCount);
    }

    /**
     * @param  array<string, mixed>  $templeInfo
     * @return array{0: string, 1: ?string}
     */
    private function dispatchToSubscriber(
        object $subscriber,
        TempleNotificationCampaignModel $campaign,
        string $subjectLine,
        string $htmlBody,
        array $templeInfo,
    ): array {
        if ($campaign->channel !== 'email') {
            return ['sent', null];
        }

        if (empty($subscriber->unsubscribe_token)) {
            $subscriber->forceFill(['unsubscribe_token' => Str::random(48)])->save();
        }

        $unsubscribeUrl = Route::has('subscribe.unsubscribe') && $subscriber->unsubscribe_token
            ? route('subscribe.unsubscribe', ['token' => $subscriber->unsubscribe_token])
            : null;

        try {
            Mail::to($subscriber->email)->send(new CampaignNotificationMail(
                subscriber: $subscriber,
                subjectLine: $subjectLine,
                campaignTitle: $campaign->title,
                htmlBody: $htmlBody,
                templeInfo: $templeInfo,
                unsubscribeUrl: $unsubscribeUrl,
            ));

            return ['sent', null];
        } catch (\Throwable $exception) {
            Log::error('Failed to send campaign email', [
                'campaign_id' => $campaign->id,
                'subscriber_id' => $subscriber->id,
                'error' => $exception->getMessage(),
            ]);

            return ['failed', Str::limit($exception->getMessage(), 500)];
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function buildNotificationLogRow(
        object $subscriber,
        TempleNotificationCampaignModel $campaign,
        string $subjectLine,
        string $htmlBody,
        string $status,
        ?string $errorMessage,
        Carbon $sentAt,
    ): array {
        return [
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriber->id,
            'recipient_email' => $subscriber->email,
            'recipient_phone' => $subscriber->phone,
            'channel' => $campaign->channel,
            'status' => $status,
            'subject' => $subjectLine,
            'content' => $htmlBody,
            'error_message' => $errorMessage,
            'sent_at' => $sentAt,
            'delivered_at' => $status === 'sent' ? $sentAt : null,
            'created_at' => $sentAt,
            'updated_at' => $sentAt,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $logRows
     * @param  list<int|string>  $subscriberIds
     */
    private function persistChunkResults(
        array $logRows,
        array $subscriberIds,
        Carbon $sentAt,
        int &$logsCount,
    ): void {
        if ($logRows === []) {
            return;
        }

        TempleNotificationLog::query()->insert($logRows);

        if ($subscriberIds !== []) {
            EmailSubscriber::query()
                ->whereIn('id', $subscriberIds)
                ->update([
                    'last_sent_at' => $sentAt,
                    'updated_at' => $sentAt,
                ]);
        }

        $logsCount += count($logRows);
    }

    private function finalizeCampaignDispatch(
        TempleNotificationCampaignModel $lockedCampaign,
        Carbon $sentAt,
        int $logsCount,
        int $sentCount,
    ): void {
        $lockedCampaign->recipient_count = $logsCount;
        $lockedCampaign->sent_count = $sentCount;
        $lockedCampaign->delivered_count = $sentCount;
        $lockedCampaign->sent_at = $sentAt;
        $lockedCampaign->status = $lockedCampaign->schedule_type === 'recurring' ? 'scheduled' : 'completed';
        $lockedCampaign->save();
    }

    /**
     * Resolve only active, opted-in subscribers that belong to the selected audience.
     *
     * @return Builder<EmailSubscriber>
     */
    private function resolveRecipients(TempleNotificationCampaignModel $campaign): Builder
    {
        $recipients = EmailSubscriber::query()
            ->whereIn('status', [
                EmailSubscriberStatus::ACTIVE->value,
                EmailSubscriberStatus::VERIFIED->value,
                'subscribed',
            ])
            ->whereNull('unsubscribed_at');

        return match ($campaign->target_type) {
            'none' => $recipients->whereKey([]),
            'all_subscribers' => $recipients,
            'all_buddhists' => $this->constrainBuddhistProfiles($recipients, true),
            'all_event_subscribers' => $recipients->where(function (Builder $query): void {
                $query->where('subscription_type', 'events')
                    ->orWhere('subscription_type', 'like', '%events%');
            }),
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
                fn (Builder $query) => $query->where(function (Builder $sub) use ($filters): void {
                    $type = (string) $filters['subscription_type'];
                    $sub->where('subscription_type', $type);
                    if ($type !== 'all') {
                        $sub->orWhere('subscription_type', 'all')
                            ->orWhere('subscription_type', 'like', '%'.$type.'%');
                    }
                })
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
        if ($filters === null || $filters === []) {
            return false;
        }

        $allowedFilters = ['subscription_type', 'frequency', 'buddhist_only'];
        $allowedSubscriptionTypes = array_map(
            static fn (SubscriptionType $type): string => $type->value,
            SubscriptionType::cases()
        );

        $hasDisallowedKeys = array_diff(array_keys($filters), $allowedFilters) !== [];
        $hasNoNonEmptyValues = array_filter(
            $filters,
            static fn (mixed $filter): bool => $filter !== null && $filter !== ''
        ) === [];
        $hasInvalidSubscriptionType = isset($filters['subscription_type'])
            && ! in_array($filters['subscription_type'], $allowedSubscriptionTypes, true);
        $hasInvalidFrequency = isset($filters['frequency'])
            && ! in_array($filters['frequency'], ['daily', 'weekly', 'monthly'], true);

        if ($hasDisallowedKeys || $hasNoNonEmptyValues || $hasInvalidSubscriptionType || $hasInvalidFrequency) {
            return false;
        }

        return $this->hasValidBuddhistOnlyFilter($filters);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function hasValidBuddhistOnlyFilter(array $filters): bool
    {
        if (! array_key_exists('buddhist_only', $filters)) {
            return true;
        }

        $buddhistOnly = $filters['buddhist_only'];
        if ($buddhistOnly === null || $buddhistOnly === '') {
            return false;
        }

        return filter_var($buddhistOnly, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) !== null;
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
}
