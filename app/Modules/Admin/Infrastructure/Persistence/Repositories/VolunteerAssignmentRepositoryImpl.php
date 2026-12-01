<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\VolunteerAssignment as VolunteerAssignmentModel;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerAssignmentRepositoryInterface;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;

class VolunteerAssignmentRepositoryImpl implements VolunteerAssignmentRepositoryInterface
{
    protected VolunteerAssignmentModel $model;

    public function __construct(VolunteerAssignmentModel $model)
    {
        $this->model = $model;
    }

    /** @return VolunteerAssignmentEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (VolunteerAssignmentModel $m) => $this->mapToEntity($m))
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

    private function mapToEntity(VolunteerAssignmentModel $m): VolunteerAssignmentEntity
    {
        return new VolunteerAssignmentEntity(
            id: $m->id,
            team_id: $m->team_id,
            event_id: $m->event_id,
            buddhist_id: $m->buddhist_id,
            task_description: $m->task_description,
            shift_start: $m->shift_start ? Carbon::parse($m->shift_start) : null,
            shift_end: $m->shift_end ? Carbon::parse($m->shift_end) : null,
            status: $m->status,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
