<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\VolunteerAssignment as VolunteerAssignmentModel;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerAssignmentRepositoryInterface;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class VolunteerAssignmentRepositoryImpl extends BaseRepository implements VolunteerAssignmentRepositoryInterface
{
    protected VolunteerAssignmentModel $model;

    public function __construct(VolunteerAssignmentModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, VolunteerAssignmentEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (VolunteerAssignmentModel $model): VolunteerAssignmentEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity
    {
        $model = $this->model->create([
            'team_id' => $entity->getTeamId(),
            'event_id' => $entity->getEventId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'task_description' => $entity->getTaskDescription(),
            'shift_start' => $entity->getShiftStart()?->toDateString(),
            'shift_end' => $entity->getShiftEnd()?->toDateString(),
            'status' => $entity->getStatus(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): VolunteerAssignmentEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('VolunteerAssignment not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'team_id' => $entity->getTeamId(),
            'event_id' => $entity->getEventId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'task_description' => $entity->getTaskDescription(),
            'shift_start' => $entity->getShiftStart()?->toDateString(),
            'shift_end' => $entity->getShiftEnd()?->toDateString(),
            'status' => $entity->getStatus(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('VolunteerAssignment with identifier not found');
        }

        return true;
    }

    private function mapToEntity(VolunteerAssignmentModel $model): VolunteerAssignmentEntity
    {
        return new VolunteerAssignmentEntity(
            id: $model->id,
            team_id: $model->team_id,
            event_id: $model->event_id,
            buddhist_id: $model->buddhist_id,
            task_description: $model->task_description,
            shift_start: $this->parseCarbon($model->shift_start),
            shift_end: $this->parseCarbon($model->shift_end),
            status: $model->status,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
