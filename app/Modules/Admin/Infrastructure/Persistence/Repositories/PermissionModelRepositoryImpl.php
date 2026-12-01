<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\PermissionModel as PermissionModelModel;
use App\Modules\Admin\Application\Contracts\Repositories\PermissionModelRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class PermissionModelRepositoryImpl implements PermissionModelRepositoryInterface
{
    protected PermissionModelModel $model;

    public function __construct(PermissionModelModel $model)
    {
        $this->model = $model;
    }

    /** @return PermissionModelEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, PermissionModelModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PermissionModelModel $model): PermissionModelEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(PermissionModelEntity $entity): PermissionModelEntity
    {
        $model = $this->model->create([
            'model_id' => $entity->getModelId(),
            'permission_id' => $entity->getPermissionId(),
            'record_id' => $entity->getRecordId(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): PermissionModelEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('PermissionModel not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(PermissionModelEntity $entity): PermissionModelEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'model_id' => $entity->getModelId(),
            'permission_id' => $entity->getPermissionId(),
            'record_id' => $entity->getRecordId(),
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
            throw new NotFoundException('PermissionModel with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PermissionModelModel $m): PermissionModelEntity
    {
        return new PermissionModelEntity(
            id: $m->id,
            model_id: $m->model_id,
            permission_id: $m->permission_id,
            record_id: $m->record_id,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
