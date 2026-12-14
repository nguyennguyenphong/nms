<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\PrayerRequest as PrayerRequestModel;
use App\Modules\Admin\Application\Contracts\Repositories\PrayerRequestRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class PrayerRequestRepositoryImpl extends BaseRepository implements PrayerRequestRepositoryInterface
{
    protected PrayerRequestModel $model;

    public function __construct(PrayerRequestModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, PrayerRequestEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, PrayerRequestModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PrayerRequestModel $model): PrayerRequestEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function getTotalPrayerRequests(): int
    {
        return $this->model->newQuery()->count();
    }

    public function create(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        $model = $this->model->create([
            'requester_buddhist_id' => $entity->getRequesterBuddhistId(),
            'requester_name' => $entity->getRequesterName(),
            'requester_phone' => $entity->getRequesterPhone(),
            'requester_email' => $entity->getRequesterEmail(),
            'request_type' => $entity->getRequestType(),
            'content' => $entity->getContent(),
            'is_public' => $entity->getIsPublic(),
            'status' => $entity->getStatus(),
            'scheduled_date' => $entity->getScheduledDate()?->toDateString(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): PrayerRequestEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('PrayerRequest not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'requester_buddhist_id' => $entity->getRequesterBuddhistId(),
            'requester_name' => $entity->getRequesterName(),
            'requester_phone' => $entity->getRequesterPhone(),
            'requester_email' => $entity->getRequesterEmail(),
            'request_type' => $entity->getRequestType(),
            'content' => $entity->getContent(),
            'is_public' => $entity->getIsPublic(),
            'status' => $entity->getStatus(),
            'scheduled_date' => $entity->getScheduledDate()?->toDateString(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('PrayerRequest with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PrayerRequestModel $model): PrayerRequestEntity
    {
        return new PrayerRequestEntity(
            id: $model->id,
            requesterBuddhistId: $model->requester_buddhist_id,
            requesterName: $model->requester_name,
            requesterPhone: $model->requester_phone,
            requesterEmail: $model->requester_email,
            requestType: $model->request_type,
            content: $model->content,
            isPublic: $model->is_public,
            status: $model->status,
            scheduledDate: $this->parseCarbon($model->scheduled_date),
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
