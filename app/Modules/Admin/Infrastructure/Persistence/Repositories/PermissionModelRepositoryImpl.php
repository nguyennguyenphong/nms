<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\PermissionModel as PermissionModelModel;
use App\Modules\Admin\Application\Contracts\Repositories\PermissionModelRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class PermissionModelRepositoryImpl extends BaseRepository implements PermissionModelRepositoryInterface
{
    protected PermissionModelModel $model;

    public function __construct(PermissionModelModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, PermissionModelEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, PermissionModelModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PermissionModelModel $model): PermissionModelEntity => $this->mapToEntity($model)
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

    private function mapToEntity(PermissionModelModel $model): PermissionModelEntity
    {
        return new PermissionModelEntity(
            id: $model->id,
            model_id: $model->model_id,
            permission_id: $model->permission_id,
            record_id: $model->record_id,
            is_active: $model->is_active,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
