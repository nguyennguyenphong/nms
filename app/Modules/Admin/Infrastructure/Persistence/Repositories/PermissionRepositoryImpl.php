<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Permission as PermissionModel;
use App\Modules\Admin\Application\Contracts\Repositories\PermissionRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class PermissionRepositoryImpl implements PermissionRepositoryInterface
{
    protected PermissionModel $model;

    public function __construct(PermissionModel $model)
    {
        $this->model = $model;
    }

    public function paginate(int $perPage = 10): int
    {
        $totalRecords = $this->model->count();

        return (int) ceil($totalRecords / $perPage);
    }

    /** @return PermissionEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, PermissionModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PermissionModel $model): PermissionEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(PermissionEntity $entity): PermissionEntity
    {
        $model = $this->model->create([
            'permission_name' => $entity->getPermissionName(),
            'description' => $entity->getDescription(),
            'resource' => $entity->getResource(),
            'action' => $entity->getAction(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): PermissionEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Permissions not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(PermissionEntity $entity): PermissionEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();

        $model->fill([
            'permission_name' => $entity->getPermissionName(),
            'description' => $entity->getDescription(),
            'resource' => $entity->getResource(),
            'action' => $entity->getAction(),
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
            throw new NotFoundException('Permission with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PermissionModel $m): PermissionEntity
    {
        return new PermissionEntity(
            id: $m->id,
            permission_name: $m->permission_name,
            description: $m->description,
            resource: $m->resource,
            action: $m->action,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
