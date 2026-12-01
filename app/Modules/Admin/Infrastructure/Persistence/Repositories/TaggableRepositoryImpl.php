<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\TaggableRepositoryInterface;
use App\Models\Taggable as TaggableModel;
use Carbon\Carbon;

class TaggableRepositoryImpl implements TaggableRepositoryInterface
{
    protected TaggableModel $model;

    public function __construct(TaggableModel $model)
    {
        $this->model = $model;
    }

    /** @return TaggableEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TaggableModel $m) => $this->mapToEntity($m))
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

    private function mapToEntity(TaggableModel $m): TaggableEntity
    {
        return new TaggableEntity(
            id: $m->id,
            tag_id: $m->tag_id,
            taggable_type: $m->taggable_type,
            taggable_id: $m->taggable_id,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null
        );
    }
}
