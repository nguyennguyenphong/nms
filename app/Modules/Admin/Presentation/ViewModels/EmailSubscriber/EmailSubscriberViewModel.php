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
        /** @var array<int, string> */
        public readonly array $subscribedTypes,
        public readonly string $frequency,
        public readonly string $status,
        public readonly string $locale,
        public readonly ?string $verifiedAt,
        public readonly ?string $lastSentAt,
        public readonly string $subscribedAt,
        public readonly ?string $unsubscribedAt,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly string $detailUrl,
        public readonly string $deleteConfirmationUrl,
        public readonly string $deleteUrl,
    ) {}

    public static function fromEntity(EmailSubscriberEntity $entity): self
    {
        $id = $entity->getId();

        return new self(
            id: $id,
            email: $entity->getEmail(),
            name: $entity->getName(),
            phone: $entity->getPhone(),
            buddhistId: $entity->getBuddhistId(),
            userId: $entity->getUserId(),
            subscriptionType: $entity->getSubscriptionType(),
            subscribedTypes: $entity->getSubscribedTypes(),
            frequency: $entity->getFrequency(),
            status: $entity->getStatus(),
            locale: $entity->getLocale(),
            verifiedAt: $entity->getVerifiedAt()?->toDateTimeString(),
            lastSentAt: $entity->getLastSentAt()?->toDateTimeString(),
            subscribedAt: $entity->getSubscribedAt()?->toDateTimeString() ?? '',
            unsubscribedAt: $entity->getUnsubscribedAt()?->toDateTimeString(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            detailUrl: route('admin.email-subscriber.detail', $id),
            deleteConfirmationUrl: route('admin.email-subscriber.confirmDelete', $id),
            deleteUrl: route('admin.email-subscriber.delete', $id),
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
            'subscribed_types' => $this->subscribedTypes,
            'frequency' => $this->frequency,
            'status' => $this->status,
            'locale' => $this->locale,
            'verified_at' => self::formatNullableDatetime($this->verifiedAt),
            'last_sent_at' => self::formatNullableDatetime($this->lastSentAt),
            'subscribed_at' => self::formatNullableDatetime($this->subscribedAt),
            'unsubscribed_at' => self::formatNullableDatetime($this->unsubscribedAt),
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'detail_url' => $this->detailUrl,
            'delete_confirmation_url' => $this->deleteConfirmationUrl,
            'delete_url' => $this->deleteUrl,
        ];
    }
}
