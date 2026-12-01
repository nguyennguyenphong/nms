<?php

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;

class UpdateEmailSubscriberUseCase
{
    protected EmailSubscriberService $service;

    public function __construct(EmailSubscriberService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): EmailSubscriberEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = EmailSubscriberEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            email: isset($data['email']) ? $data['email'] : $existing->getEmail(),
            name: isset($data['name']) ? $data['name'] : $existing->getName(),
            phone: isset($data['phone']) ? $data['phone'] : $existing->getPhone(),
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : $existing->getBuddhistId(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            subscription_type: isset($data['subscription_type']) ? $data['subscription_type'] : $existing->getSubscriptionType(),
            frequency: isset($data['frequency']) ? $data['frequency'] : $existing->getFrequency(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            verification_token: isset($data['verification_token']) ? $data['verification_token'] : $existing->getVerificationToken(),
            verified_at: isset($data['verified_at']) ? $data['verified_at'] : $existing->getVerifiedAt(),
            last_sent_at: isset($data['last_sent_at']) ? $data['last_sent_at'] : $existing->getLastSentAt(),
            subscribed_at: isset($data['subscribed_at']) ? $data['subscribed_at'] : $existing->getSubscribedAt(),
            unsubscribed_at: isset($data['unsubscribed_at']) ? $data['unsubscribed_at'] : $existing->getUnsubscribedAt()
        );

        return $this->service->update($entity);
    }
}
