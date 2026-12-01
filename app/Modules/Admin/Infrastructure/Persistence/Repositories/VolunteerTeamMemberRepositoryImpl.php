<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamMemberRepositoryInterface;
use App\Models\VolunteerTeamMember as VolunteerTeamMemberModel;
use Carbon\Carbon;

class VolunteerTeamMemberRepositoryImpl implements VolunteerTeamMemberRepositoryInterface
{
    protected VolunteerTeamMemberModel $model;

    public function __construct(VolunteerTeamMemberModel $model)
    {
        $this->model = $model;
    }

    /** @return VolunteerTeamMemberEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (VolunteerTeamMemberModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity
    {
        $model = $this->model->create([
            'team_id' => $entity->getTeamId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'joined_at' => $entity->getJoinedAt()?->toDateString(),
            'left_at' => $entity->getLeftAt()?->toDateString(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): VolunteerTeamMemberEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('VolunteerTeamMember not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'team_id' => $entity->getTeamId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'joined_at' => $entity->getJoinedAt()?->toDateString(),
            'left_at' => $entity->getLeftAt()?->toDateString(),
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
            throw new NotFoundException('VolunteerTeamMember with identifier not found');
        }

        return true;
    }

    private function mapToEntity(VolunteerTeamMemberModel $m): VolunteerTeamMemberEntity
    {
        return new VolunteerTeamMemberEntity(
            id: $m->id,
            team_id: $m->team_id,
            buddhist_id: $m->buddhist_id,
            joined_at: $m->joined_at ? Carbon::parse($m->joined_at) : null,
            left_at: $m->left_at ? Carbon::parse($m->left_at) : null,
            is_active: $m->is_active,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
