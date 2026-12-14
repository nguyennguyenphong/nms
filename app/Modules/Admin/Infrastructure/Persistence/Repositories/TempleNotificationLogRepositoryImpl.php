<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationLog as TempleNotificationLogModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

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
            ->with('campaign')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn (TempleNotificationLogModel $model): TempleNotificationLogEntity => $this->mapToEntity($model))
            ->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with('campaign');
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $like = '%'.$escapedSearch.'%';

            $query->where(function ($searchQuery) use ($like, $search): void {
                if (is_numeric($search)) {
                    $searchQuery->where('id', (int) $search);
                }

                $searchQuery->orWhere('recipient_email', 'like', $like)
                    ->orWhere('recipient_phone', 'like', $like)
                    ->orWhere('channel', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhere('status', 'like', $like)
                    ->orWhere('provider', 'like', $like)
                    ->orWhere('provider_message_id', 'like', $like)
                    ->orWhereHas('campaign', function ($campaignQuery) use ($like): void {
                        $campaignQuery->where('title', 'like', $like);
                    });
            });
        }

        if (! empty($filters['channel'])) {
            $query->where('channel', $filters['channel']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['campaign_id'])) {
            $query->where('campaign_id', (int) $filters['campaign_id']);
        }

        $allowedSorts = [
            'id',
            'channel',
            'status',
            'sent_at',
            'delivered_at',
            'opened_at',
            'clicked_at',
            'created_at',
            'updated_at',
        ];
        $sortBy = in_array($filters['sort_by'] ?? '', $allowedSorts, true)
            ? $filters['sort_by']
            : 'updated_at';
        $sortDirection = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $perPage = (int) ($filters['per_page'] ?? 10);
        $perPage = $perPage > 0 && $perPage <= 200 ? $perPage : 10;
        $page = $this->resolvePage($filters);

        return $query->orderBy($sortBy, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNotificationLogModel $model): TempleNotificationLogEntity => $this->mapToEntity($model));
    }

    /**
     * @return array{total: int, sent: int, delivered: int, failed: int}
     */
    public function getStats(): array
    {
        $row = $this->model->newQuery()
            ->selectRaw("
                COUNT(*) as total_count,
                COUNT(CASE WHEN status = 'sent' THEN 1 END) as sent_count,
                COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered_count,
                COUNT(CASE WHEN status = 'failed' THEN 1 END) as failed_count
            ")
            ->first();

        return [
            'total' => (int) ($row->total_count ?? 0),
            'sent' => (int) ($row->sent_count ?? 0),
            'delivered' => (int) ($row->delivered_count ?? 0),
            'failed' => (int) ($row->failed_count ?? 0),
        ];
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
            'sent_at' => $entity->getSentAt()?->toDateTimeString(),
            'delivered_at' => $entity->getDeliveredAt()?->toDateTimeString(),
            'opened_at' => $entity->getOpenedAt()?->toDateTimeString(),
            'clicked_at' => $entity->getClickedAt()?->toDateTimeString(),
        ]);
        $model->load('campaign');

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleNotificationLogEntity
    {
        $model = $this->model->query()->with('campaign')->where('id', $id)->first();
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
            'sent_at' => $entity->getSentAt()?->toDateTimeString(),
            'delivered_at' => $entity->getDeliveredAt()?->toDateTimeString(),
            'opened_at' => $entity->getOpenedAt()?->toDateTimeString(),
            'clicked_at' => $entity->getClickedAt()?->toDateTimeString(),
        ]);
        $model->save();
        $model->load('campaign');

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
            campaignId: $model->campaign_id,
            subscriberId: $model->subscriber_id,
            recipientEmail: $model->recipient_email,
            recipientPhone: $model->recipient_phone,
            channel: $model->channel,
            subject: $model->subject,
            content: $model->content,
            status: $model->status,
            errorMessage: $model->error_message,
            provider: $model->provider,
            providerMessageId: $model->provider_message_id,
            sentAt: $this->parseCarbon($model->sent_at),
            deliveredAt: $this->parseCarbon($model->delivered_at),
            openedAt: $this->parseCarbon($model->opened_at),
            clickedAt: $this->parseCarbon($model->clicked_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            campaignTitle: $model->campaign?->title,
        );
    }
}
