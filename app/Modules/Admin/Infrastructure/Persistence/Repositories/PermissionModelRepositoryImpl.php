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
        $model = $this->model->query()->whereKey($id)->first();
        if ($model === null) {
            throw new NotFoundException('PermissionModel with identifier not found');
        }

        $actorId = auth('admin')->id() ?? auth()->id();
        $model->forceFill([
            'is_active' => false,
            'updated_by' => $actorId !== null ? (int) $actorId : $model->updated_by,
        ])->save();

        return (bool) $model->delete();
    }

    private function mapToEntity(PermissionModelModel $model): PermissionModelEntity
    {
        return new PermissionModelEntity(
            id: $model->id,
            modelId: $model->model_id,
            permissionId: $model->permission_id,
            recordId: $model->record_id,
            isActive: $model->is_active,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
