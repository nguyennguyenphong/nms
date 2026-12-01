<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\SecurityLog as SecurityLogModel;
use App\Modules\Admin\Application\Contracts\Repositories\SecurityLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class SecurityLogRepositoryImpl implements SecurityLogRepositoryInterface
{
    protected SecurityLogModel $model;

    public function __construct(SecurityLogModel $model)
    {
        $this->model = $model;
    }

    /** @return SecurityLogEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, SecurityLogModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (SecurityLogModel $model): SecurityLogEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(SecurityLogEntity $entity): SecurityLogEntity
    {
        $model = $this->model->create([
            'user_id' => $entity->getUserId(),
            'event_type' => $entity->getEventType(),
            'description' => $entity->getDescription(),
            'location' => $entity->getLocation(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'device' => $entity->getDevice(),
            'status' => $entity->getStatus(),
            'severity' => $entity->getSeverity(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): SecurityLogEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('SecurityLog not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(SecurityLogEntity $entity): SecurityLogEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'user_id' => $entity->getUserId(),
            'event_type' => $entity->getEventType(),
            'description' => $entity->getDescription(),
            'location' => $entity->getLocation(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'device' => $entity->getDevice(),
            'status' => $entity->getStatus(),
            'severity' => $entity->getSeverity(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('SecurityLog with identifier not found');
        }

        return true;
    }

    private function mapToEntity(SecurityLogModel $m): SecurityLogEntity
    {
        return new SecurityLogEntity(
            id: $m->id,
            user_id: $m->user_id,
            event_type: $m->event_type,
            description: $m->description,
            location: $m->location,
            ip_address: $m->ip_address,
            user_agent: $m->user_agent,
            device: $m->device,
            status: $m->status,
            severity: $m->severity,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null
        );
    }
}
