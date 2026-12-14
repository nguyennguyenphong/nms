<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleTag as TempleTagModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleTagRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class TempleTagRepositoryImpl extends BaseRepository implements TempleTagRepositoryInterface
{
    protected TempleTagModel $model;

    public function __construct(TempleTagModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, TempleTagEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleTagModel $model): TempleTagEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleTagEntity $entity): TempleTagEntity
    {
        $model = $this->model->create([
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleTagEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleTag not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleTagEntity $entity): TempleTagEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleTag with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleTagModel $model): TempleTagEntity
    {
        return new TempleTagEntity(
            id: $model->id,
            name: $model->name,
            slug: $model->slug,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
