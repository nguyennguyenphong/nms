<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationLog as TempleNotificationLogModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class TempleNotificationLogRepositoryImpl extends BaseRepository implements TempleNotificationLogRepositoryInterface
{
    protected TempleNotificationLogModel $model;

    public function __construct(TempleNotificationLogModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, TempleNotificationLogEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleNotificationLogModel $model): TempleNotificationLogEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        $model = $this->model->create([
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

    public function findById(int $id): TempleNotificationLogEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleNotificationLog not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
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

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleNotificationLog with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleNotificationLogModel $model): TempleNotificationLogEntity
    {
        return new TempleNotificationLogEntity(
            id: $model->id,
            campaign_id: $model->campaign_id,
            subscriber_id: $model->subscriber_id,
            recipient_email: $model->recipient_email,
            recipient_phone: $model->recipient_phone,
            channel: $model->channel,
            subject: $model->subject,
            content: $model->content,
            status: $model->status,
            error_message: $model->error_message,
            provider: $model->provider,
            provider_message_id: $model->provider_message_id,
            sent_at: $this->parseCarbon($model->sent_at),
            delivered_at: $this->parseCarbon($model->delivered_at),
            opened_at: $this->parseCarbon($model->opened_at),
            clicked_at: $this->parseCarbon($model->clicked_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at)
        );
    }
}
