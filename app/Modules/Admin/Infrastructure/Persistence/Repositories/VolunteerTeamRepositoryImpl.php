<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\VolunteerTeam as VolunteerTeamModel;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamRepositoryInterface;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;

class VolunteerTeamRepositoryImpl implements VolunteerTeamRepositoryInterface
{
    protected VolunteerTeamModel $model;

    public function __construct(VolunteerTeamModel $model)
    {
        $this->model = $model;
    }

    /** @return VolunteerTeamEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (VolunteerTeamModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function getTotalVolunteerTeams(): int
    {
        return $this->model->newQuery()->count();
    }

    public function create(VolunteerTeamEntity $entity): VolunteerTeamEntity
    {
        $model = $this->model->create([
            'team_name' => $entity->getTeamName(),
            'description' => $entity->getDescription(),
            'leader_id' => $entity->getLeaderId(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): VolunteerTeamEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('VolunteerTeam not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(VolunteerTeamEntity $entity): VolunteerTeamEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'team_name' => $entity->getTeamName(),
            'description' => $entity->getDescription(),
            'leader_id' => $entity->getLeaderId(),
            'is_active' => $entity->getIsActive(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('VolunteerTeam with identifier not found');
        }

        return true;
    }

    private function mapToEntity(VolunteerTeamModel $m): VolunteerTeamEntity
    {
        return new VolunteerTeamEntity(
            id: $m->id,
            team_name: $m->team_name,
            description: $m->description,
            leader_id: $m->leader_id,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
