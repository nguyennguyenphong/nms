<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CreateEmailSubscriberUseCase extends BaseUseCase
{
    public function __construct(protected EmailSubscriberService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): EmailSubscriberEntity
    {
        $actorId = $this->resolveAuthId();
        $status = isset($data['status']) ? (string) $data['status'] : 'active';
        $now = Carbon::now();

        $verifiedAt = match (true) {
            ! empty($data['verified_at']) => Carbon::parse((string) $data['verified_at']),
            $status === 'verified' => $now,
            default => null,
        };

        $unsubscribedAt = match (true) {
            ! empty($data['unsubscribed_at']) => Carbon::parse((string) $data['unsubscribed_at']),
            $status === 'unsubscribed' => $now,
            default => null,
        };

        $rawTypes = $data['subscription_type'] ?? 'all';
        $typesList = is_array($rawTypes) ? $rawTypes : explode(',', (string) $rawTypes);
        $normalizedTypes = array_values(array_unique(array_filter(array_map('strval', $typesList))));
        $subscriptionType = ($normalizedTypes === [] || in_array('all', $normalizedTypes, true))
            ? 'all'
            : implode(',', $normalizedTypes);

        $entity = EmailSubscriberEntity::create(
            email: isset($data['email']) ? mb_strtolower(trim((string) $data['email'])) : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : null,
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            subscriptionType: $subscriptionType,
            frequency: isset($data['frequency']) ? (string) $data['frequency'] : 'weekly',
            status: $status,
            verificationToken: isset($data['verification_token']) ? (string) $data['verification_token'] : Str::random(32),
            verifiedAt: $verifiedAt,
            lastSentAt: ! empty($data['last_sent_at']) ? Carbon::parse((string) $data['last_sent_at']) : null,
            subscribedAt: ! empty($data['subscribed_at']) ? Carbon::parse((string) $data['subscribed_at']) : $now,
            unsubscribedAt: $unsubscribedAt,
            createdBy: $actorId,
            updatedBy: $actorId,
            unsubscribeToken: isset($data['unsubscribe_token']) ? (string) $data['unsubscribe_token'] : Str::random(48),
        );

        return $this->service->create($entity);
    }
}
