<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Like as LikeModel;
use App\Modules\Admin\Application\Contracts\Repositories\LikeRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class LikeRepositoryImpl extends BaseRepository implements LikeRepositoryInterface
{
    protected LikeModel $model;

    public function __construct(LikeModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, LikeEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, LikeModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (LikeModel $model): LikeEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(LikeEntity $entity): LikeEntity
    {
        $model = $this->model->create([
            'likeable_type' => $entity->getLikeableType(),
            'likeable_id' => $entity->getLikeableId(),
            'user_id' => $entity->getUserId(),
            'reaction_type' => $entity->getReactionType(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): LikeEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('Like not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(LikeEntity $entity): LikeEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'likeable_type' => $entity->getLikeableType(),
            'likeable_id' => $entity->getLikeableId(),
            'user_id' => $entity->getUserId(),
            'reaction_type' => $entity->getReactionType(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Like with identifier not found');
        }

        return true;
    }

    private function mapToEntity(LikeModel $model): LikeEntity
    {
        return new LikeEntity(
            id: $model->id,
            likeable_type: $model->likeable_type,
            likeable_id: $model->likeable_id,
            user_id: $model->user_id,
            reaction_type: $model->reaction_type,
            created_at: $this->parseCarbon($model->created_at)
        );
    }
}
