<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleModelHasMedia as TempleModelHasMediaModel;
use App\Modules\Admin\Application\Contracts\Repositories\ModelHasMediaRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class ModelHasMediaRepositoryImpl implements ModelHasMediaRepositoryInterface
{
    protected TempleModelHasMediaModel $model;

    public function __construct(TempleModelHasMediaModel $model)
    {
        $this->model = $model;
    }

    /** @return ModelHasMediaEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, TempleModelHasMediaModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleModelHasMediaModel $model): ModelHasMediaEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(ModelHasMediaEntity $entity): ModelHasMediaEntity
    {
        $model = $this->model->create([
            'media_id' => $entity->getMediaId(),
            'model_type' => $entity->getModelType(),
            'model_id' => $entity->getModelId(),
            'collection_name' => $entity->getCollectionName(),
            'name' => $entity->getName(),
            'order_column' => $entity->getOrderColumn(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): ModelHasMediaEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('ModelHasMedia not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(ModelHasMediaEntity $entity): ModelHasMediaEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'media_id' => $entity->getMediaId(),
            'model_type' => $entity->getModelType(),
            'model_id' => $entity->getModelId(),
            'collection_name' => $entity->getCollectionName(),
            'name' => $entity->getName(),
            'order_column' => $entity->getOrderColumn(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('ModelHasMedia with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleModelHasMediaModel $m): ModelHasMediaEntity
    {
        return new ModelHasMediaEntity(
            id: $m->id,
            media_id: $m->media_id,
            model_type: $m->model_type,
            model_id: $m->model_id,
            collection_name: $m->collection_name,
            name: $m->name,
            order_column: $m->order_column,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
