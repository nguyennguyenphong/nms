<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\EmailSubscriber;

use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class EmailSubscriberViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly ?string $name,
        public readonly ?string $phone,
        public readonly ?int $buddhistId,
        public readonly ?int $userId,
        public readonly string $subscriptionType,
        public readonly string $frequency,
        public readonly string $status,
        public readonly ?string $verificationToken,
        public readonly ?string $verifiedAt,
        public readonly ?string $lastSentAt,
        public readonly string $subscribedAt,
        public readonly ?string $unsubscribedAt,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(EmailSubscriberEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            email: $entity->getEmail(),
            name: $entity->getName(),
            phone: $entity->getPhone(),
            buddhistId: $entity->getBuddhistId(),
            userId: $entity->getUserId(),
            subscriptionType: $entity->getSubscriptionType(),
            frequency: $entity->getFrequency(),
            status: $entity->getStatus(),
            verificationToken: $entity->getVerificationToken(),
            verifiedAt: $entity->getVerifiedAt()?->toDateTimeString(),
            lastSentAt: $entity->getLastSentAt()?->toDateTimeString(),
            subscribedAt: $entity->getSubscribedAt()?->toDateTimeString() ?? '',
            unsubscribedAt: $entity->getUnsubscribedAt()?->toDateTimeString(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'phone' => $this->phone,
            'buddhist_id' => $this->buddhistId,
            'user_id' => $this->userId,
            'subscription_type' => $this->subscriptionType,
            'frequency' => $this->frequency,
            'status' => $this->status,
            'verification_token' => $this->verificationToken,
            'verified_at' => $this->verifiedAt,
            'last_sent_at' => $this->lastSentAt,
            'subscribed_at' => $this->subscribedAt,
            'unsubscribed_at' => $this->unsubscribedAt,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
