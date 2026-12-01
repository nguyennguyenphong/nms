<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Role as RoleModel;
use App\Modules\Admin\Application\Contracts\Repositories\RoleRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class RoleRepositoryImpl implements RoleRepositoryInterface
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

    /** @return RoleEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, RoleModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (RoleModel $model): RoleModel =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(RoleEntity $entity): RoleModel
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

    private function mapToEntity(RoleModel $m): RoleEntity
    {
        return new RoleEntity(
            id: $m->id,
            role_name: $m->role_name,
            description: $m->description,
            is_system: $m->is_system,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }

    public function syncPermissions(int $roleId, array $permissionIds): void
    {
        $model = $this->model->find($roleId);
        if ($model) {
            $model->permissions()->sync($permissionIds);
        }
    }
}
