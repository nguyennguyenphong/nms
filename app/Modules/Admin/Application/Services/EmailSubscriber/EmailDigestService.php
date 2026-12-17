<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\EmailSubscriber;

use App\Helpers\DateTimeHelper;
use App\Models\CharityActivity;
use App\Models\DharmaVoice;
use App\Models\EmailSubscriber;
use App\Models\TempleEvent;
use App\Models\TempleInfo;
use App\Models\TempleNews;
use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationLog;
use App\Models\TempleRetreat;
use App\Models\TempleScripture;
use App\Modules\Admin\Domain\Enums\EmailSubscriberStatus;
use App\Modules\Admin\Domain\Enums\SubscriptionFrequency;
use App\Modules\Admin\Domain\Enums\SubscriptionType;
use App\Modules\Admin\Infrastructure\Mail\SubscriberDigestMail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class EmailDigestService
{
    /**
     * Dispatch digest emails to all eligible subscribers that are due at the given time.
     *
     * @return array{processed: int, sent: int, failed: int, skipped: int}
     */
    public function dispatchDueDigests(?Carbon $now = null, ?string $frequency = null, bool $force = false): array
    {
        $currentTime = $now ?? Carbon::now();
        $processed = 0;
        $sent = 0;
        $failed = 0;
        $skipped = 0;

        $query = EmailSubscriber::query()
            ->whereIn('status', [
                EmailSubscriberStatus::ACTIVE->value,
                EmailSubscriberStatus::VERIFIED->value,
                'subscribed',
            ])
            ->whereNull('unsubscribed_at');

        if ($frequency !== null && $frequency !== '') {
            $query->where('frequency', $frequency);
        }

        $query->chunkById(200, function (Collection $subscribers) use (
            $currentTime,
            $force,
            &$processed,
            &$sent,
            &$failed,
            &$skipped
        ): void {
            foreach ($subscribers as $subscriber) {
                $processed++;

                if (! $force && ! $this->isSubscriberDue($subscriber, $currentTime)) {
                    $skipped++;

                    continue;
                }

                $ok = $this->sendDigestToSubscriber($subscriber, $currentTime, skipIfEmpty: true);
                if ($ok === null) {
                    $skipped++;
                } elseif ($ok) {
                    $sent++;
                } else {
                    $failed++;
                }
            }
        });

        return [
            'processed' => $processed,
            'sent' => $sent,
            'failed' => $failed,
            'skipped' => $skipped,
        ];
    }

    /**
     * Determine if a subscriber is due to receive a digest based on frequency and last_sent_at.
     */
    public function isSubscriberDue(EmailSubscriber $subscriber, Carbon $now): bool
    {
        if (! in_array($subscriber->status, [
            EmailSubscriberStatus::ACTIVE->value,
            EmailSubscriberStatus::VERIFIED->value,
            'subscribed',
        ], true) || $subscriber->unsubscribed_at !== null) {
            return false;
        }

        if ($subscriber->last_sent_at === null) {
            return true;
        }

        $lastSent = $subscriber->last_sent_at->copy();

        return match ($subscriber->frequency) {
            SubscriptionFrequency::DAILY->value => $lastSent->lt($now->copy()->startOfDay()),
            SubscriptionFrequency::MONTHLY->value => $lastSent->lt($now->copy()->startOfMonth()),
            default => $lastSent->lt($now->copy()->startOfWeek()),
        };
    }

    /**
     * Build a full preview payload (metadata, sections, and rendered HTML) without sending.
     *
     * @return array{
     *     recipient_email: string,
     *     recipient_name: string,
     *     frequency_label: string,
     *     subscription_type_labels: list<string>,
     *     subject: string,
     *     sections: array<int, array{type: string, title: string, items: array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>}>,
     *     total_items: int,
     *     html: string
     * }
     */
    public function previewDigestForSubscriber(
        EmailSubscriber $subscriber,
        ?Carbon $now = null,
        bool $todayOnly = true
    ): array {
        $sentAt = $now ?? Carbon::now();
        $since = $todayOnly
            ? $sentAt->copy()->startOfDay()
            : $this->resolveWindowStart($subscriber, $sentAt);
        $until = $todayOnly
            ? $sentAt->copy()->endOfDay()
            : $sentAt;
        $locale = 'vi';

        $templeInfo = $this->resolveTempleInfo();
        $sections = $this->collectSectionsForSubscriber($subscriber, $since, $until, $locale);
        $frequencyLabel = $this->resolveFrequencyLabel($subscriber->frequency, $locale);
        $subjectLine = $this->buildSubjectLine($templeInfo['name'], $frequencyLabel, $locale);
        $unsubscribeUrl = Route::has('subscribe.unsubscribe') && $subscriber->unsubscribe_token
            ? route('subscribe.unsubscribe', ['token' => $subscriber->unsubscribe_token])
            : null;

        $mailable = new SubscriberDigestMail(
            subscriber: $subscriber,
            sections: $sections,
            templeInfo: $templeInfo,
            subjectLine: $subjectLine,
            frequencyLabel: $frequencyLabel,
            unsubscribeUrl: $unsubscribeUrl,
        );

        $rawTypes = array_values(array_filter(array_map(
            static fn (string $v): string => trim($v),
            explode(',', (string) $subscriber->subscription_type)
        )));
        $typeLabels = array_map(
            static fn (string $type): string => SubscriptionType::tryFrom($type)?->label($locale) ?? $type,
            $rawTypes !== [] ? $rawTypes : [SubscriptionType::ALL->value]
        );

        $totalItems = array_reduce(
            $sections,
            static fn (int $carry, array $section): int => $carry + count($section['items']),
            0
        );

        return [
            'recipient_email' => $subscriber->email,
            'recipient_name' => trim((string) ($subscriber->name ?: $subscriber->email)),
            'frequency_label' => $frequencyLabel,
            'subscription_type_labels' => array_values($typeLabels),
            'subject' => $subjectLine,
            'sections' => $sections,
            'total_items' => $totalItems,
            'html' => $mailable->render(),
        ];
    }

    /**
     * Collect content and send a real HTML digest email to a single subscriber.
     *
     * @return bool|null Returns null when skipped because there are no items and $skipIfEmpty is true.
     */
    public function sendDigestToSubscriber(
        EmailSubscriber $subscriber,
        ?Carbon $now = null,
        bool $todayOnly = false,
        bool $skipIfEmpty = false
    ): ?bool {
        $sentAt = $now ?? Carbon::now();
        $since = $todayOnly
            ? $sentAt->copy()->startOfDay()
            : $this->resolveWindowStart($subscriber, $sentAt);
        $until = $todayOnly
            ? $sentAt->copy()->endOfDay()
            : $sentAt;
        $locale = 'vi';

        if (empty($subscriber->unsubscribe_token)) {
            $subscriber->forceFill([
                'unsubscribe_token' => Str::random(48),
            ])->save();
        }

        $templeInfo = $this->resolveTempleInfo();
        $sections = $this->collectSectionsForSubscriber($subscriber, $since, $until, $locale);
        if ($skipIfEmpty && $sections === []) {
            return null;
        }
        $frequencyLabel = $this->resolveFrequencyLabel($subscriber->frequency, $locale);
        $subjectLine = $this->buildSubjectLine($templeInfo['name'], $frequencyLabel, $locale);
        $unsubscribeUrl = Route::has('subscribe.unsubscribe') && $subscriber->unsubscribe_token
            ? route('subscribe.unsubscribe', ['token' => $subscriber->unsubscribe_token])
            : null;

        try {
            Mail::to($subscriber->email)->send(new SubscriberDigestMail(
                subscriber: $subscriber,
                sections: $sections,
                templeInfo: $templeInfo,
                subjectLine: $subjectLine,
                frequencyLabel: $frequencyLabel,
                unsubscribeUrl: $unsubscribeUrl,
            ));

            $subscriber->forceFill([
                'last_sent_at' => $sentAt,
            ])->save();

            TempleNotificationLog::query()->create([
                'campaign_id' => null,
                'subscriber_id' => $subscriber->id,
                'recipient_email' => $subscriber->email,
                'recipient_phone' => $subscriber->phone,
                'channel' => 'email',
                'status' => 'sent',
                'subject' => $subjectLine,
                'content' => $this->summarizeSectionsForLog($sections),
                'sent_at' => $sentAt,
                'delivered_at' => $sentAt,
            ]);

            return true;
        } catch (\Throwable $exception) {
            Log::error('Failed to send subscriber digest email', [
                'subscriber_id' => $subscriber->id,
                'email' => $subscriber->email,
                'error' => $exception->getMessage(),
            ]);

            TempleNotificationLog::query()->create([
                'campaign_id' => null,
                'subscriber_id' => $subscriber->id,
                'recipient_email' => $subscriber->email,
                'recipient_phone' => $subscriber->phone,
                'channel' => 'email',
                'status' => 'failed',
                'subject' => $subjectLine,
                'content' => $this->summarizeSectionsForLog($sections),
                'error_message' => Str::limit($exception->getMessage(), 500),
                'sent_at' => $sentAt,
            ]);

            return false;
        }
    }

    /**
     * Collect digest sections filtered by subscriber preferences.
     *
     * @return array<int, array{type: string, title: string, items: array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>}>
     */
    public function collectSectionsForSubscriber(
        EmailSubscriber $subscriber,
        Carbon $since,
        Carbon $until,
        string $locale = 'vi'
    ): array {
        $sections = [];

        if ($subscriber->wantsContentType(SubscriptionType::NOTIFICATIONS->value)) {
            $items = $this->queryNotifications($since, $until);
            if ($items !== []) {
                $sections[] = [
                    'type' => SubscriptionType::NOTIFICATIONS->value,
                    'title' => SubscriptionType::NOTIFICATIONS->label($locale),
                    'items' => $items,
                ];
            }
        }

        if ($subscriber->wantsContentType(SubscriptionType::EVENTS->value)) {
            $items = $this->queryEvents($since, $until);
            if ($items !== []) {
                $sections[] = [
                    'type' => SubscriptionType::EVENTS->value,
                    'title' => SubscriptionType::EVENTS->label($locale),
                    'items' => $items,
                ];
            }
        }

        if ($subscriber->wantsContentType(SubscriptionType::NEWS->value)) {
            $items = $this->queryNews($since, $until);
            if ($items !== []) {
                $sections[] = [
                    'type' => SubscriptionType::NEWS->value,
                    'title' => SubscriptionType::NEWS->label($locale),
                    'items' => $items,
                ];
            }
        }

        if ($subscriber->wantsContentType(SubscriptionType::DHARMA->value)) {
            $items = $this->queryDharma($since, $until);
            if ($items !== []) {
                $sections[] = [
                    'type' => SubscriptionType::DHARMA->value,
                    'title' => SubscriptionType::DHARMA->label($locale),
                    'items' => $items,
                ];
            }
        }

        if ($subscriber->wantsContentType(SubscriptionType::CHARITY->value)) {
            $items = $this->queryCharity($since, $until);
            if ($items !== []) {
                $sections[] = [
                    'type' => SubscriptionType::CHARITY->value,
                    'title' => SubscriptionType::CHARITY->label($locale),
                    'items' => $items,
                ];
            }
        }

        return $sections;
    }

    private function resolveWindowStart(EmailSubscriber $subscriber, Carbon $now): Carbon
    {
        if ($subscriber->last_sent_at !== null) {
            return $subscriber->last_sent_at->copy();
        }

        return match ($subscriber->frequency) {
            SubscriptionFrequency::DAILY->value => $now->copy()->subDay(),
            SubscriptionFrequency::MONTHLY->value => $now->copy()->subMonth(),
            default => $now->copy()->subWeek(),
        };
    }

    /**
     * @return array{name: string, slogan?: ?string, address?: ?string, contact?: ?string}
     */
    public function resolveTempleInfo(): array
    {
        $info = TempleInfo::query()->first();

        if ($info === null) {
            return [
                'name' => (string) config('app.name', 'Chùa Long Khánh'),
                'slogan' => null,
                'address' => null,
                'contact' => null,
            ];
        }

        $contactParts = array_filter([$info->phone, $info->email]);

        return [
            'name' => $info->name ?: (string) config('app.name', 'Chùa Long Khánh'),
            'slogan' => $info->slogan,
            'address' => $info->address,
            'contact' => $contactParts !== [] ? implode(' · ', $contactParts) : null,
        ];
    }

    /**
     * @return array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>
     */
    private function queryNotifications(Carbon $since, Carbon $until): array
    {
        return TempleNotificationCampaign::query()
            ->whereIn('status', ['scheduled', 'completed'])
            ->where('created_at', '>=', $since)
            ->where('created_at', '<=', $until)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (TempleNotificationCampaign $campaign): array => [
                'title' => $campaign->title,
                'summary' => Str::limit(strip_tags((string) ($campaign->description ?? '')), 180),
                'meta' => DateTimeHelper::formatNullableDateTime($campaign->created_at, 'H:i'),
                'url' => url('/'),
            ])
            ->all();
    }

    /**
     * @return array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>
     */
    private function queryEvents(Carbon $since, Carbon $until): array
    {
        $events = TempleEvent::query()
            ->where('status', 'published')
            ->where(function ($query) use ($since, $until): void {
                $query->whereBetween('created_at', [$since, $until])
                    ->orWhereBetween('start_date', [$since, $until]);
            })
            ->orderByDesc('start_date')
            ->limit(4)
            ->get()
            ->map(fn (TempleEvent $event): array => [
                'title' => $event->title,
                'summary' => Str::limit(strip_tags((string) ($event->description ?? '')), 180),
                'meta' => trim(implode(' · ', array_filter([
                    DateTimeHelper::formatNullableDateTime($event->start_date, 'H:i'),
                    $event->location,
                ]))),
                'url' => Route::has('ritual-retreat.index') ? route('ritual-retreat.index') : url('/'),
            ])
            ->all();

        $retreats = TempleRetreat::query()
            ->whereIn('status', ['published', 'ongoing'])
            ->where('created_at', '>=', $since)
            ->orderByDesc('start_time')
            ->limit(3)
            ->get()
            ->map(fn (TempleRetreat $retreat): array => [
                'title' => $retreat->retreat_name,
                'summary' => Str::limit(strip_tags((string) ($retreat->description ?? '')), 180),
                'meta' => DateTimeHelper::formatNullableDateTime($retreat->start_time, 'H:i'),
                'url' => Route::has('ritual-retreat.index') ? route('ritual-retreat.index') : url('/'),
            ])
            ->all();

        return array_slice(array_merge($events, $retreats), 0, 5);
    }

    /**
     * @return array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>
     */
    private function queryNews(Carbon $since, Carbon $until): array
    {
        return TempleNews::query()
            ->where('status', 'published')
            ->where(function ($query) use ($since, $until): void {
                $query->whereBetween('published_at', [$since, $until])
                    ->orWhereBetween('created_at', [$since, $until]);
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (TempleNews $news): array => [
                'title' => $news->title,
                'summary' => Str::limit(strip_tags((string) ($news->summary ?: $news->content)), 180),
                'meta' => DateTimeHelper::formatNullableDate($news->published_at ?? $news->created_at),
                'url' => Route::has('news.show') && $news->slug ? route('news.show', ['slug' => $news->slug]) : url('/tin-tuc'),
            ])
            ->all();
    }

    /**
     * @return array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>
     */
    private function queryDharma(Carbon $since, Carbon $until): array
    {
        $voices = DharmaVoice::query()
            ->where('status', 'published')
            ->whereBetween('created_at', [$since, $until])
            ->orderByDesc('created_at')
            ->limit(3)
            ->get()
            ->map(fn (DharmaVoice $voice): array => [
                'title' => $voice->title,
                'summary' => Str::limit(strip_tags((string) ($voice->description ?? '')), 180),
                'meta' => trim(implode(' · ', array_filter([
                    $voice->monastic_name,
                    DateTimeHelper::formatNullableDate($voice->created_at),
                ]))),
                'url' => Route::has('dharma-voice.index') ? route('dharma-voice.index') : url('/phap-am'),
            ])
            ->all();

        $scriptures = TempleScripture::query()
            ->where('is_public', true)
            ->whereBetween('created_at', [$since, $until])
            ->orderByDesc('created_at')
            ->limit(3)
            ->get()
            ->map(fn (TempleScripture $scripture): array => [
                'title' => $scripture->title,
                'summary' => Str::limit(strip_tags((string) ($scripture->summary ?: $scripture->content)), 180),
                'meta' => trim(implode(' · ', array_filter([
                    $scripture->author,
                    DateTimeHelper::formatNullableDate($scripture->created_at),
                ]))),
                'url' => url('/'),
            ])
            ->all();

        return array_slice(array_merge($voices, $scriptures), 0, 5);
    }

    /**
     * @return array<int, array{title: string, summary?: ?string, meta?: ?string, url?: ?string}>
     */
    private function queryCharity(Carbon $since, Carbon $until): array
    {
        return CharityActivity::query()
            ->whereIn('status', ['planned', 'ongoing'])
            ->where(function ($query) use ($since, $until): void {
                $query->whereBetween('created_at', [$since, $until])
                    ->orWhereBetween('start_date', [$since, $until]);
            })
            ->orderByDesc('start_date')
            ->limit(5)
            ->get()
            ->map(fn (CharityActivity $activity): array => [
                'title' => $activity->title,
                'summary' => Str::limit(strip_tags((string) ($activity->description ?? '')), 180),
                'meta' => trim(implode(' · ', array_filter([
                    DateTimeHelper::formatNullableDate($activity->start_date),
                    $activity->address,
                ]))),
                'url' => url('/'),
            ])
            ->all();
    }

    private function resolveFrequencyLabel(string $frequency, string $locale): string
    {
        $enum = SubscriptionFrequency::tryFrom($frequency) ?? SubscriptionFrequency::WEEKLY;

        return $enum->label($locale);
    }

    private function buildSubjectLine(string $templeName, string $frequencyLabel, string $locale): string
    {
        return match ($locale) {
            'en' => "[{$templeName}] {$frequencyLabel} Digest",
            'zh' => "[{$templeName}] {$frequencyLabel}资讯摘要",
            default => "[{$templeName}] Bản tin {$frequencyLabel}",
        };
    }

    /**
     * @param  array<int, array{type: string, title: string, items: array<int, array<string, mixed>>}>  $sections
     */
    private function summarizeSectionsForLog(array $sections): string
    {
        if ($sections === []) {
            return 'Digest sent (no new items in period).';
        }

        $parts = array_map(
            static fn (array $section): string => $section['title'].' ('.count($section['items']).')',
            $sections
        );

        return 'Digest sections: '.implode(', ', $parts);
    }
}
