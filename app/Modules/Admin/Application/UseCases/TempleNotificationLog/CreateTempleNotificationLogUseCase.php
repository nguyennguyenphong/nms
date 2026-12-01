<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use Illuminate\Support\Str;

class CreateTempleNotificationLogUseCase
{
    protected TempleNotificationLogService $service;

    public function __construct(TempleNotificationLogService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleNotificationLogEntity
    {
        $entity = TempleNotificationLogEntity::create(
            code: (string) Str::uuid7(),
            campaign_id: isset($data['campaign_id']) ? $data['campaign_id'] : null,
            subscriber_id: isset($data['subscriber_id']) ? $data['subscriber_id'] : null,
            recipient_email: isset($data['recipient_email']) ? $data['recipient_email'] : null,
            recipient_phone: isset($data['recipient_phone']) ? $data['recipient_phone'] : null,
            channel: isset($data['channel']) ? $data['channel'] : null,
            subject: isset($data['subject']) ? $data['subject'] : null,
            content: isset($data['content']) ? $data['content'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            error_message: isset($data['error_message']) ? $data['error_message'] : null,
            provider: isset($data['provider']) ? $data['provider'] : null,
            provider_message_id: isset($data['provider_message_id']) ? $data['provider_message_id'] : null,
            sent_at: isset($data['sent_at']) ? $data['sent_at'] : null,
            delivered_at: isset($data['delivered_at']) ? $data['delivered_at'] : null,
            opened_at: isset($data['opened_at']) ? $data['opened_at'] : null,
            clicked_at: isset($data['clicked_at']) ? $data['clicked_at'] : null
        );

        return $this->service->create($entity);
    }
}
