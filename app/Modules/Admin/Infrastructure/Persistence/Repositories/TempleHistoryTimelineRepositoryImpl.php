<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleHistoryTimeline as TempleHistoryTimelineModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHistoryTimelineRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class TempleHistoryTimelineRepositoryImpl extends BaseRepository implements TempleHistoryTimelineRepositoryInterface
{
    public function __construct(
        protected TempleHistoryTimelineModel $model
    ) {}

    /**
     * @return array<int, TempleHistoryTimelineEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleHistoryTimelineModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleHistoryTimelineModel $model): TempleHistoryTimelineEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity
    {
        $model = $this->model->create([
            'history_year' => $entity->getHistoryYear(),
            'history_timeline_name' => $entity->getHistoryTimelineName(),
            'description' => $entity->getDescription(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleHistoryTimelineEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleHistoryTimeline not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'history_year' => $entity->getHistoryYear(),
            'history_timeline_name' => $entity->getHistoryTimelineName(),
            'description' => $entity->getDescription(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleHistoryTimeline with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleHistoryTimelineModel $model): TempleHistoryTimelineEntity
    {
        return new TempleHistoryTimelineEntity(
            id: $model->id,
            history_year: $model->history_year,
            history_timeline_name: $model->history_timeline_name,
            description: $model->description,
            is_active: $model->is_active,
            display_order: $model->display_order,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
