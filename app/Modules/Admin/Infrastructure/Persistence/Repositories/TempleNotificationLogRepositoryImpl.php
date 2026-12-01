<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationLogRepositoryInterface;
use App\Models\TempleNotificationLog as TempleNotificationLogModel;
use Carbon\Carbon;

class TempleNotificationLogRepositoryImpl implements TempleNotificationLogRepositoryInterface
{
    protected TempleNotificationLogModel $model;

    public function __construct(TempleNotificationLogModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleNotificationLogEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleNotificationLogModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
            'campaign_id' => $entity->getCampaignId(),
            'subscriber_id' => $entity->getSubscriberId(),
            'recipient_email' => $entity->getRecipientEmail(),
            'recipient_phone' => $entity->getRecipientPhone(),
            'channel' => $entity->getChannel(),
            'subject' => $entity->getSubject(),
            'content' => $entity->getContent(),
            'status' => $entity->getStatus(),
            'error_message' => $entity->getErrorMessage(),
            'provider' => $entity->getProvider(),
            'provider_message_id' => $entity->getProviderMessageId(),
            'sent_at' => $entity->getSentAt()?->toDateString(),
            'delivered_at' => $entity->getDeliveredAt()?->toDateString(),
            'opened_at' => $entity->getOpenedAt()?->toDateString(),
            'clicked_at' => $entity->getClickedAt()?->toDateString(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findByCode(string $code): TempleNotificationLogEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('TempleNotificationLog not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
        $model->fill([
            'campaign_id' => $entity->getCampaignId(),
            'subscriber_id' => $entity->getSubscriberId(),
            'recipient_email' => $entity->getRecipientEmail(),
            'recipient_phone' => $entity->getRecipientPhone(),
            'channel' => $entity->getChannel(),
            'subject' => $entity->getSubject(),
            'content' => $entity->getContent(),
            'status' => $entity->getStatus(),
            'error_message' => $entity->getErrorMessage(),
            'provider' => $entity->getProvider(),
            'provider_message_id' => $entity->getProviderMessageId(),
            'sent_at' => $entity->getSentAt()?->toDateString(),
            'delivered_at' => $entity->getDeliveredAt()?->toDateString(),
            'opened_at' => $entity->getOpenedAt()?->toDateString(),
            'clicked_at' => $entity->getClickedAt()?->toDateString(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleNotificationLog with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleNotificationLogModel $m): TempleNotificationLogEntity
    {
        return new TempleNotificationLogEntity(
            id: $m->id,
            code: $m->code,
            campaign_id: $m->campaign_id,
            subscriber_id: $m->subscriber_id,
            recipient_email: $m->recipient_email,
            recipient_phone: $m->recipient_phone,
            channel: $m->channel,
            subject: $m->subject,
            content: $m->content,
            status: $m->status,
            error_message: $m->error_message,
            provider: $m->provider,
            provider_message_id: $m->provider_message_id,
            sent_at: $m->sent_at ? Carbon::parse($m->sent_at) : null,
            delivered_at: $m->delivered_at ? Carbon::parse($m->delivered_at) : null,
            opened_at: $m->opened_at ? Carbon::parse($m->opened_at) : null,
            clicked_at: $m->clicked_at ? Carbon::parse($m->clicked_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null
        );
    }
}
