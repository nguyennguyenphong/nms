<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;

class UpdateTempleNotificationLogUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationLogService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TempleNotificationLogEntity
    {
        $existing = $this->service->findById($id);
        $entity = TempleNotificationLogEntity::update(
            id: $existing->getId(),
            campaignId: isset($data['campaign_id']) ? (int) $data['campaign_id'] : $existing->getCampaignId(),
            subscriberId: isset($data['subscriber_id']) ? (int) $data['subscriber_id'] : $existing->getSubscriberId(),
            recipientEmail: isset($data['recipient_email']) ? (string) $data['recipient_email'] : $existing->getRecipientEmail(),
            recipientPhone: isset($data['recipient_phone']) ? (string) $data['recipient_phone'] : $existing->getRecipientPhone(),
            channel: isset($data['channel']) ? (string) $data['channel'] : $existing->getChannel(),
            subject: isset($data['subject']) ? (string) $data['subject'] : $existing->getSubject(),
            content: isset($data['content']) ? (string) $data['content'] : $existing->getContent(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            errorMessage: isset($data['error_message']) ? (string) $data['error_message'] : $existing->getErrorMessage(),
            provider: isset($data['provider']) ? (string) $data['provider'] : $existing->getProvider(),
            providerMessageId: isset($data['provider_message_id']) ? (string) $data['provider_message_id'] : $existing->getProviderMessageId(),
            sentAt: isset($data['sent_at']) ? $data['sent_at'] : $existing->getSentAt(),
            deliveredAt: isset($data['delivered_at']) ? $data['delivered_at'] : $existing->getDeliveredAt(),
            openedAt: isset($data['opened_at']) ? $data['opened_at'] : $existing->getOpenedAt(),
            clickedAt: isset($data['clicked_at']) ? $data['clicked_at'] : $existing->getClickedAt()
        );

        return $this->service->update($entity);
    }
}
