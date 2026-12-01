<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationLog;

class TempleNotificationLogViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $campaign_id,
        public readonly ?int $subscriber_id,
        public readonly ?string $recipient_email,
        public readonly ?string $recipient_phone,
        public readonly ?string $channel,
        public readonly ?string $subject,
        public readonly ?string $content,
        public readonly ?string $status,
        public readonly ?string $error_message,
        public readonly ?string $provider,
        public readonly ?string $provider_message_id,
        public readonly ?string $sent_at,
        public readonly ?string $delivered_at,
        public readonly ?string $opened_at,
        public readonly ?string $clicked_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            campaign_id: $entity->getCampaignId(),
            subscriber_id: $entity->getSubscriberId(),
            recipient_email: $entity->getRecipientEmail(),
            recipient_phone: $entity->getRecipientPhone(),
            channel: $entity->getChannel(),
            subject: $entity->getSubject(),
            content: $entity->getContent(),
            status: $entity->getStatus(),
            error_message: $entity->getErrorMessage(),
            provider: $entity->getProvider(),
            provider_message_id: $entity->getProviderMessageId(),
            sent_at: $entity->getSentAt()?->toDateTimeString(),
            delivered_at: $entity->getDeliveredAt()?->toDateTimeString(),
            opened_at: $entity->getOpenedAt()?->toDateTimeString(),
            clicked_at: $entity->getClickedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString()
        );
    }
}
