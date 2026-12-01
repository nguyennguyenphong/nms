<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;

class UpdateTempleNotificationLogUseCase
{
    protected TempleNotificationLogService $service;

    public function __construct(TempleNotificationLogService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): TempleNotificationLogEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = TempleNotificationLogEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            campaign_id: isset($data['campaign_id']) ? $data['campaign_id'] : $existing->getCampaignId(),
            subscriber_id: isset($data['subscriber_id']) ? $data['subscriber_id'] : $existing->getSubscriberId(),
            recipient_email: isset($data['recipient_email']) ? $data['recipient_email'] : $existing->getRecipientEmail(),
            recipient_phone: isset($data['recipient_phone']) ? $data['recipient_phone'] : $existing->getRecipientPhone(),
            channel: isset($data['channel']) ? $data['channel'] : $existing->getChannel(),
            subject: isset($data['subject']) ? $data['subject'] : $existing->getSubject(),
            content: isset($data['content']) ? $data['content'] : $existing->getContent(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            error_message: isset($data['error_message']) ? $data['error_message'] : $existing->getErrorMessage(),
            provider: isset($data['provider']) ? $data['provider'] : $existing->getProvider(),
            provider_message_id: isset($data['provider_message_id']) ? $data['provider_message_id'] : $existing->getProviderMessageId(),
            sent_at: isset($data['sent_at']) ? $data['sent_at'] : $existing->getSentAt(),
            delivered_at: isset($data['delivered_at']) ? $data['delivered_at'] : $existing->getDeliveredAt(),
            opened_at: isset($data['opened_at']) ? $data['opened_at'] : $existing->getOpenedAt(),
            clicked_at: isset($data['clicked_at']) ? $data['clicked_at'] : $existing->getClickedAt()
        );

        return $this->service->update($entity);
    }
}
