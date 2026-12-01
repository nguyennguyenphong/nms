<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\RoleUser as RoleUserModel;
use App\Modules\Admin\Application\Contracts\Repositories\RoleUserRepositoryInterface;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class RoleUserRepositoryImpl implements RoleUserRepositoryInterface
{
    protected RoleUserModel $model;

    public function __construct(RoleUserModel $model)
    {
        $this->model = $model;
    }

    /** @return RoleUserEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, RoleUserModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (RoleUserModel $model): RoleUserEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(RoleUserEntity $entity): RoleUserEntity
    {
        $model = $this->model->create([
            'user_id' => $entity->getUserId(),
            'role_id' => $entity->getRoleId(),
            'assigned_at' => $entity->getAssignedAt()?->toDateString(),
            'assigned_by' => $entity->getAssignedBy(),
            'revoked_at' => $entity->getRevokedAt()?->toDateString(),
            'revoked_by' => $entity->getRevokedBy(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): RoleUserEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('RoleUser not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(RoleUserEntity $entity): RoleUserEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'user_id' => $entity->getUserId(),
            'role_id' => $entity->getRoleId(),
            'assigned_at' => $entity->getAssignedAt()?->toDateString(),
            'assigned_by' => $entity->getAssignedBy(),
            'revoked_at' => $entity->getRevokedAt()?->toDateString(),
            'revoked_by' => $entity->getRevokedBy(),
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
            throw new NotFoundException('RoleUser with identifier not found');
        }

        return true;
    }

    private function mapToEntity(RoleUserModel $m): RoleUserEntity
    {
        return new RoleUserEntity(
            id: $m->id,
            user_id: $m->user_id,
            role_id: $m->role_id,
            assigned_at: $m->assigned_at ? Carbon::parse($m->assigned_at) : null,
            assigned_by: $m->assigned_by,
            revoked_at: $m->revoked_at ? Carbon::parse($m->revoked_at) : null,
            revoked_by: $m->revoked_by,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
