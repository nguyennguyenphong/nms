<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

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
    public function execute(int $id, array $data): EmailSubscriberEntity
    {
        $existing = $this->service->findById($id);
        $entity = EmailSubscriberEntity::update(
            id: $existing->getId(),
            email: isset($data['email']) ? (string) $data['email'] : $existing->getEmail(),
            name: isset($data['name']) ? (string) $data['name'] : $existing->getName(),
            phone: isset($data['phone']) ? (string) $data['phone'] : $existing->getPhone(),
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : $existing->getBuddhistId(),
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            subscriptionType: isset($data['subscription_type']) ? (string) $data['subscription_type'] : $existing->getSubscriptionType(),
            frequency: isset($data['frequency']) ? (string) $data['frequency'] : $existing->getFrequency(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            verificationToken: isset($data['verification_token']) ? (string) $data['verification_token'] : $existing->getVerificationToken(),
            verifiedAt: isset($data['verified_at']) ? ($data['verified_at'] instanceof Carbon ? $data['verified_at'] : Carbon::parse((string) $data['verified_at'])) : $existing->getVerifiedAt(),
            lastSentAt: isset($data['last_sent_at']) ? ($data['last_sent_at'] instanceof Carbon ? $data['last_sent_at'] : Carbon::parse((string) $data['last_sent_at'])) : $existing->getLastSentAt(),
            subscribedAt: isset($data['subscribed_at']) ? ($data['subscribed_at'] instanceof Carbon ? $data['subscribed_at'] : Carbon::parse((string) $data['subscribed_at'])) : $existing->getSubscribedAt(),
            unsubscribedAt: isset($data['unsubscribed_at']) ? ($data['unsubscribed_at'] instanceof Carbon ? $data['unsubscribed_at'] : Carbon::parse((string) $data['unsubscribed_at'])) : $existing->getUnsubscribedAt()
        );

        return $this->service->update($entity);
    }
}
