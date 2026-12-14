<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleModelHasMedia as TempleModelHasMediaModel;
use App\Modules\Admin\Application\Contracts\Repositories\ModelHasMediaRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class ModelHasMediaRepositoryImpl extends BaseRepository implements ModelHasMediaRepositoryInterface
{
    protected TempleModelHasMediaModel $model;

    public function __construct(TempleModelHasMediaModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, ModelHasMediaEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleModelHasMediaModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleModelHasMediaModel $model): ModelHasMediaEntity => $this->mapToEntity($model)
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

    private function mapToEntity(TempleModelHasMediaModel $model): ModelHasMediaEntity
    {
        return new ModelHasMediaEntity(
            id: $model->id,
            media_id: $model->media_id,
            model_type: $model->model_type,
            model_id: $model->model_id,
            collection_name: $model->collection_name,
            name: $model->name,
            order_column: $model->order_column,
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
