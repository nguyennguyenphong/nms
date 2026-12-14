<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\VolunteerTeamMember as VolunteerTeamMemberModel;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamMemberRepositoryInterface;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class VolunteerTeamMemberRepositoryImpl extends BaseRepository implements VolunteerTeamMemberRepositoryInterface
{
    protected VolunteerTeamMemberModel $model;

    public function __construct(VolunteerTeamMemberModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, VolunteerTeamMemberEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (VolunteerTeamMemberModel $model): VolunteerTeamMemberEntity => $this->mapToEntity($model))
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

    private function mapToEntity(VolunteerTeamMemberModel $model): VolunteerTeamMemberEntity
    {
        return new VolunteerTeamMemberEntity(
            id: $model->id,
            team_id: $model->team_id,
            buddhist_id: $model->buddhist_id,
            joined_at: $this->parseCarbon($model->joined_at),
            left_at: $this->parseCarbon($model->left_at),
            is_active: $model->is_active,
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
