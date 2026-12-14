<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationLog;

use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleNotificationLogViewModel extends BaseViewModel
{
    public readonly string $channelLabel;

    public readonly string $statusLabel;

    public function __construct(
        public readonly int $id,
        public readonly int $campaignId,
        public readonly ?string $campaignTitle,
        public readonly int $subscriberId,
        public readonly ?string $recipientEmail,
        public readonly ?string $recipientPhone,
        public readonly string $channel,
        public readonly ?string $subject,
        public readonly ?string $content,
        public readonly string $status,
        public readonly ?string $errorMessage,
        public readonly ?string $provider,
        public readonly ?string $providerMessageId,
        public readonly ?string $sentAt,
        public readonly ?string $deliveredAt,
        public readonly ?string $openedAt,
        public readonly ?string $clickedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {
        $this->channelLabel = NotificationChannel::tryFrom($this->channel)?->label() ?? $this->channel;

        $statusKey = 'admin.templeNotificationLog.statuses.'.$this->status;
        $translatedStatus = __($statusKey);
        $this->statusLabel = is_string($translatedStatus) && $translatedStatus !== $statusKey
            ? $translatedStatus
            : match ($this->status) {
                'sent' => 'Đã gửi',
                'delivered' => 'Đã nhận',
                'opened' => 'Đã mở',
                'clicked' => 'Đã nhấp',
                'failed' => 'Thất bại',
                default => 'Chờ gửi',
            };
    }

    public static function fromEntity(TempleNotificationLogEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            campaignId: $entity->getCampaignId(),
            campaignTitle: $entity->getCampaignTitle(),
            subscriberId: $entity->getSubscriberId(),
            recipientEmail: $entity->getRecipientEmail(),
            recipientPhone: $entity->getRecipientPhone(),
            channel: $entity->getChannel(),
            subject: $entity->getSubject(),
            content: $entity->getContent(),
            status: $entity->getStatus(),
            errorMessage: $entity->getErrorMessage(),
            provider: $entity->getProvider(),
            providerMessageId: $entity->getProviderMessageId(),
            sentAt: $entity->getSentAt()?->toDateTimeString(),
            deliveredAt: $entity->getDeliveredAt()?->toDateTimeString(),
            openedAt: $entity->getOpenedAt()?->toDateTimeString(),
            clickedAt: $entity->getClickedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'campaign_id' => $this->campaignId,
            'campaign_title' => $this->campaignTitle,
            'campaign_url' => $this->campaignId > 0 ? route('admin.temple-notification-campaign.detail', $this->campaignId) : null,
            'subscriber_id' => $this->subscriberId,
            'recipient_email' => $this->recipientEmail,
            'recipient_phone' => $this->recipientPhone,
            'channel' => $this->channel,
            'channel_label' => $this->channelLabel,
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => $this->status,
            'status_label' => $this->statusLabel,
            'error_message' => $this->errorMessage,
            'provider' => $this->provider,
            'provider_message_id' => $this->providerMessageId,
            'sent_at' => self::formatNullableDatetime($this->sentAt),
            'delivered_at' => self::formatNullableDatetime($this->deliveredAt),
            'opened_at' => self::formatNullableDatetime($this->openedAt),
            'clicked_at' => self::formatNullableDatetime($this->clickedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'detail_url' => route('admin.temple-notification-log.detail', $this->id),
            'delete_confirmation_url' => route('admin.temple-notification-log.confirmDelete', $this->id),
            'delete_url' => route('admin.temple-notification-log.delete', $this->id),
        ];
    }
}
