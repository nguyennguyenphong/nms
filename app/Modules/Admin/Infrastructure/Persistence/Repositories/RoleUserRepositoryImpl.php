<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\RoleUser as RoleUserModel;
use App\Modules\Admin\Application\Contracts\Repositories\RoleUserRepositoryInterface;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class RoleUserRepositoryImpl extends BaseRepository implements RoleUserRepositoryInterface
{
    public function __construct(
        protected RoleUserModel $model
    ) {}

    /**
     * @return array<int, RoleUserEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, RoleUserModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (RoleUserModel $model): RoleUserEntity => $this->mapToEntity($model))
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

    private function mapToEntity(RoleUserModel $model): RoleUserEntity
    {
        return new RoleUserEntity(
            id: $model->id,
            user_id: $model->user_id,
            role_id: $model->role_id,
            assigned_at: $this->parseCarbon($model->assigned_at),
            assigned_by: $model->assigned_by,
            revoked_at: $this->parseCarbon($model->revoked_at),
            revoked_by: $model->revoked_by,
            is_active: $model->is_active,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
