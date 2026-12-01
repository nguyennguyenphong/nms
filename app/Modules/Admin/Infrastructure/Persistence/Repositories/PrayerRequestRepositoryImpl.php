<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\PrayerRequestRepositoryInterface;
use App\Models\PrayerRequest as PrayerRequestModel;
use Carbon\Carbon;

class PrayerRequestRepositoryImpl implements PrayerRequestRepositoryInterface
{
    protected PrayerRequestModel $model;

    public function __construct(PrayerRequestModel $model)
    {
        $this->model = $model;
    }

    /** @return PrayerRequestEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (PrayerRequestModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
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

    public function findByCode(string $code): PrayerRequestEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('PrayerRequest not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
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

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('PrayerRequest with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PrayerRequestModel $m): PrayerRequestEntity
    {
        return new PrayerRequestEntity(
            id: $m->id,
            code: $m->code,
            requester_buddhist_id: $m->requester_buddhist_id,
            requester_name: $m->requester_name,
            requester_phone: $m->requester_phone,
            requester_email: $m->requester_email,
            request_type: $m->request_type,
            content: $m->content,
            is_public: $m->is_public,
            status: $m->status,
            scheduled_date: $m->scheduled_date ? Carbon::parse($m->scheduled_date) : null,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
