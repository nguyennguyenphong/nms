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
            'assigned_at' => $entity->getAssignedAt()?->toDateTimeString() ?? now(),
            'assigned_by' => $entity->getAssignedBy(),
            'revoked_at' => $entity->getIsActive() ? null : ($entity->getRevokedAt()?->toDateTimeString() ?? now()),
            'revoked_by' => $entity->getIsActive() ? null : $entity->getRevokedBy(),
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
            'assigned_at' => $entity->getAssignedAt()?->toDateTimeString() ?? $model->assigned_at,
            'assigned_by' => $entity->getAssignedBy() ?? $model->assigned_by,
            'revoked_at' => $entity->getIsActive() ? null : ($entity->getRevokedAt()?->toDateTimeString() ?? $model->revoked_at ?? now()),
            'revoked_by' => $entity->getIsActive() ? null : ($entity->getRevokedBy() ?? $model->revoked_by),
            'is_active' => $entity->getIsActive(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->whereKey($id)->first();
        if ($model === null) {
            throw new NotFoundException('RoleUser with identifier not found');
        }

        $actorId = auth('admin')->id() ?? auth()->id();
        $model->forceFill([
            'is_active' => false,
            'revoked_at' => $model->revoked_at ?? now(),
            'revoked_by' => $model->revoked_by ?? ($actorId !== null ? (int) $actorId : null),
            'updated_by' => $actorId !== null ? (int) $actorId : $model->updated_by,
        ])->save();

        return (bool) $model->delete();
    }

    private function mapToEntity(RoleUserModel $model): RoleUserEntity
    {
        return new RoleUserEntity(
            id: $model->id,
            userId: $model->user_id,
            roleId: $model->role_id,
            assignedAt: $this->parseCarbon($model->assigned_at),
            assignedBy: $model->assigned_by,
            revokedAt: $this->parseCarbon($model->revoked_at),
            revokedBy: $model->revoked_by,
            isActive: $model->is_active,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
