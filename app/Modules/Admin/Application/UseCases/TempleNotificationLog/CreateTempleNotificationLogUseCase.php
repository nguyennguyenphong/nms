<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;

class CreateTempleNotificationLogUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationLogService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleNotificationLogEntity
    {
        $entity = TempleNotificationLogEntity::create(
            campaignId: isset($data['campaign_id']) ? (int) $data['campaign_id'] : null,
            subscriberId: isset($data['subscriber_id']) ? (int) $data['subscriber_id'] : null,
            recipientEmail: isset($data['recipient_email']) ? (string) $data['recipient_email'] : null,
            recipientPhone: isset($data['recipient_phone']) ? (string) $data['recipient_phone'] : null,
            channel: isset($data['channel']) ? (string) $data['channel'] : null,
            subject: isset($data['subject']) ? (string) $data['subject'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            errorMessage: isset($data['error_message']) ? (string) $data['error_message'] : null,
            provider: isset($data['provider']) ? (string) $data['provider'] : null,
            providerMessageId: isset($data['provider_message_id']) ? (string) $data['provider_message_id'] : null,
            sentAt: isset($data['sent_at']) ? $data['sent_at'] : null,
            deliveredAt: isset($data['delivered_at']) ? $data['delivered_at'] : null,
            openedAt: isset($data['opened_at']) ? $data['opened_at'] : null,
            clickedAt: isset($data['clicked_at']) ? $data['clicked_at'] : null
        );

        return $this->service->create($entity);
    }
}
