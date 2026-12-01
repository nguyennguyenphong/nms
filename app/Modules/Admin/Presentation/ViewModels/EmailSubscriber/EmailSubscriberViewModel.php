<?php

namespace App\Modules\Admin\Presentation\ViewModels\EmailSubscriber;

class EmailSubscriberViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $email,
        public readonly ?string $name,
        public readonly ?string $phone,
        public readonly ?int $buddhist_id,
        public readonly ?int $user_id,
        public readonly ?string $subscription_type,
        public readonly ?string $frequency,
        public readonly ?string $status,
        public readonly ?string $verification_token,
        public readonly ?string $verified_at,
        public readonly ?string $last_sent_at,
        public readonly ?string $subscribed_at,
        public readonly ?string $unsubscribed_at,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?string $created_name,
        public readonly ?string $updated_name
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            email: $entity->getEmail(),
            name: $entity->getName(),
            phone: $entity->getPhone(),
            buddhist_id: $entity->getBuddhistId(),
            user_id: $entity->getUserId(),
            subscription_type: $entity->getSubscriptionType(),
            frequency: $entity->getFrequency(),
            status: $entity->getStatus(),
            verification_token: $entity->getVerificationToken(),
            verified_at: $entity->getVerifiedAt()?->toDateTimeString(),
            last_sent_at: $entity->getLastSentAt()?->toDateTimeString(),
            subscribed_at: $entity->getSubscribedAt()?->toDateTimeString(),
            unsubscribed_at: $entity->getUnsubscribedAt()?->toDateTimeString(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName()
        );
    }
}
