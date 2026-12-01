<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Model as ModelModel;
use App\Modules\Admin\Application\Contracts\Repositories\ModelRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class ModelRepositoryImpl implements ModelRepositoryInterface
{
    protected ModelModel $model;

    public function __construct(ModelModel $model)
    {
        $this->model = $model;
    }

    /** @return ModelEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, ModelModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (ModelModel $model): ModelEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(ModelEntity $entity): ModelEntity
    {
        $model = $this->model->create([
            'model_name' => $entity->getModelName(),
            'table_name' => $entity->getTableName(),
            'display_name' => $entity->getDisplayName(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): ModelEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Model not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(ModelEntity $entity): ModelEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'model_name' => $entity->getModelName(),
            'table_name' => $entity->getTableName(),
            'display_name' => $entity->getDisplayName(),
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
            throw new NotFoundException('Model with identifier not found');
        }

        return true;
    }

    private function mapToEntity(ModelModel $m): ModelEntity
    {
        return new ModelEntity(
            id: $m->id,
            model_name: $m->model_name,
            table_name: $m->table_name,
            display_name: $m->display_name,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
