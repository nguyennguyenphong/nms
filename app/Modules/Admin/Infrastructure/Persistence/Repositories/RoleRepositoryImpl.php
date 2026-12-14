<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Role as RoleModel;
use App\Modules\Admin\Application\Contracts\Repositories\RoleRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class RoleRepositoryImpl extends BaseRepository implements RoleRepositoryInterface
{
    protected RoleModel $model;

    public function __construct(RoleModel $model)
    {
        $this->model = $model;
    }

    public function paginate(int $perPage = 10): int
    {
        $totalRecords = $this->model->count();

        return (int) ceil($totalRecords / $perPage);
    }

    /**
     * @return array<int, RoleEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, RoleModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (RoleModel $model): RoleEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(RoleEntity $entity): RoleEntity
    {
        $model = $this->model->create([
            'role_name' => $entity->getRoleName(),
            'description' => $entity->getDescription(),
            'is_system' => $entity->getIsSystem(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): RoleEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Role not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(RoleEntity $entity): RoleEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'role_name' => $entity->getRoleName(),
            'description' => $entity->getDescription(),
            'is_system' => $entity->getIsSystem(),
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
            throw new NotFoundException('Role with identifier not found');
        }

        return true;
    }

    private function mapToEntity(RoleModel $model): RoleEntity
    {
        return new RoleEntity(
            id: $model->id,
            role_name: $model->role_name,
            description: $model->description,
            is_system: $model->is_system,
            is_active: $model->is_active,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function syncPermissions(int $roleId, array $permissionIds): void
    {
        $model = $this->model->find($roleId);
        if ($model) {
            $model->permissions()->sync($permissionIds);
        }
    }
}
