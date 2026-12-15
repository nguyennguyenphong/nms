<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use Carbon\Carbon;

class UpdateEmailSubscriberUseCase extends BaseUseCase
{
    public function __construct(protected EmailSubscriberService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $existing = $this->service->findById($id);
        $actorId = $this->resolveAuthId();

        $nextStatus = array_key_exists('status', $data) && $data['status'] !== null
            ? (string) $data['status']
            : $existing->getStatus();

        $verifiedAt = $existing->getVerifiedAt();
        if ($nextStatus === 'verified' && $verifiedAt === null) {
            $verifiedAt = Carbon::now();
        }

        $unsubscribedAt = $existing->getUnsubscribedAt();
        if ($nextStatus === 'unsubscribed' && $unsubscribedAt === null) {
            $unsubscribedAt = Carbon::now();
        } elseif ($nextStatus !== 'unsubscribed') {
            $unsubscribedAt = null;
        }

        $subscriptionType = array_key_exists('subscription_type', $data) && $data['subscription_type'] !== null
            ? (string) $data['subscription_type']
            : $existing->getSubscriptionType();

        $subscribedTypes = array_key_exists('subscribed_types', $data)
            ? (is_array($data['subscribed_types']) ? array_values(array_unique(array_map('strval', $data['subscribed_types']))) : [])
            : $existing->getSubscribedTypes();

        if ($subscriptionType === 'all') {
            $subscribedTypes = [];
        }

        $locale = array_key_exists('locale', $data) && $data['locale'] !== null
            ? (string) $data['locale']
            : $existing->getLocale();

        $entity = EmailSubscriberEntity::update(
            id: $existing->getId(),
            email: array_key_exists('email', $data) ? mb_strtolower(trim((string) $data['email'])) : $existing->getEmail(),
            name: array_key_exists('name', $data) ? ($data['name'] !== null ? (string) $data['name'] : null) : $existing->getName(),
            phone: array_key_exists('phone', $data) ? ($data['phone'] !== null ? (string) $data['phone'] : null) : $existing->getPhone(),
            buddhistId: array_key_exists('buddhist_id', $data) ? ($data['buddhist_id'] !== null ? (int) $data['buddhist_id'] : null) : $existing->getBuddhistId(),
            userId: array_key_exists('user_id', $data) ? ($data['user_id'] !== null ? (int) $data['user_id'] : null) : $existing->getUserId(),
            subscriptionType: $subscriptionType,
            frequency: array_key_exists('frequency', $data) && $data['frequency'] !== null ? (string) $data['frequency'] : $existing->getFrequency(),
            status: $nextStatus,
            verificationToken: array_key_exists('verification_token', $data) ? ($data['verification_token'] !== null ? (string) $data['verification_token'] : null) : $existing->getVerificationToken(),
            verifiedAt: $verifiedAt,
            lastSentAt: $existing->getLastSentAt(),
            subscribedAt: $existing->getSubscribedAt(),
            unsubscribedAt: $unsubscribedAt,
            updatedBy: $actorId,
            subscribedTypes: $subscribedTypes,
            locale: $locale,
            unsubscribeToken: $existing->getUnsubscribeToken(),
        );

        return $this->service->updateWithDirtyCheck($existing, $entity);
    }
}
