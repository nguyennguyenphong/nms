<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Like as LikeModel;
use App\Modules\Admin\Application\Contracts\Repositories\LikeRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class LikeRepositoryImpl implements LikeRepositoryInterface
{
    protected LikeModel $model;

    public function __construct(LikeModel $model)
    {
        $this->model = $model;
    }

    /** @return LikeEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, LikeModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();
        
        return $models
            ->map(fn (LikeModel $model): LikeEntity =>
                $this->mapToEntity($model)
            )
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

    private function mapToEntity(LikeModel $m): LikeEntity
    {
        return new LikeEntity(
            id: $m->id,
            likeable_type: $m->likeable_type,
            likeable_id: $m->likeable_id,
            user_id: $m->user_id,
            reaction_type: $m->reaction_type,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null
        );
    }
}
