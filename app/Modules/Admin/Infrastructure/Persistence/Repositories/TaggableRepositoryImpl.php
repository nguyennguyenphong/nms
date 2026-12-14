<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Taggable as TaggableModel;
use App\Modules\Admin\Application\Contracts\Repositories\TaggableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class TaggableRepositoryImpl extends BaseRepository implements TaggableRepositoryInterface
{
    public function __construct(
        protected TaggableModel $model
    ) {}

    /**
     * @return array<int, TaggableEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TaggableModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TaggableModel $model): TaggableEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TaggableEntity $entity): TaggableEntity
    {
        $model = $this->model->create([
            'tag_id' => $entity->getTagId(),
            'taggable_type' => $entity->getTaggableType(),
            'taggable_id' => $entity->getTaggableId(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TaggableEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('Taggable not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TaggableEntity $entity): TaggableEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'tag_id' => $entity->getTagId(),
            'taggable_type' => $entity->getTaggableType(),
            'taggable_id' => $entity->getTaggableId(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Taggable with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TaggableModel $model): TaggableEntity
    {
        return new TaggableEntity(
            id: $model->id,
            tag_id: $model->tag_id,
            taggable_type: $model->taggable_type,
            taggable_id: $model->taggable_id,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at)
        );
    }
}
