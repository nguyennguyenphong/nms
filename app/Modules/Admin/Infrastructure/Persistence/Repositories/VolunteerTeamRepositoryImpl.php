<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\VolunteerTeam as VolunteerTeamModel;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamRepositoryInterface;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class VolunteerTeamRepositoryImpl extends BaseRepository implements VolunteerTeamRepositoryInterface
{
    protected VolunteerTeamModel $model;

    public function __construct(VolunteerTeamModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, VolunteerTeamEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (VolunteerTeamModel $model): VolunteerTeamEntity => $this->mapToEntity($model))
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

    private function mapToEntity(VolunteerTeamModel $model): VolunteerTeamEntity
    {
        return new VolunteerTeamEntity(
            id: $model->id,
            teamName: $model->team_name,
            description: $model->description,
            leaderId: $model->leader_id,
            isActive: $model->is_active,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
