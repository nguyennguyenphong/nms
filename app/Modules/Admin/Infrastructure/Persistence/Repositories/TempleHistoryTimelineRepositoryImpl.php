<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleHistoryTimeline as TempleHistoryTimelineModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHistoryTimelineRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;

class TempleHistoryTimelineRepositoryImpl implements TempleHistoryTimelineRepositoryInterface
{
    protected TempleHistoryTimelineModel $model;

    public function __construct(TempleHistoryTimelineModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleHistoryTimelineEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleHistoryTimelineModel $m) => $this->mapToEntity($m))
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

    private function mapToEntity(TempleHistoryTimelineModel $m): TempleHistoryTimelineEntity
    {
        return new TempleHistoryTimelineEntity(
            id: $m->id,
            history_year: $m->history_year,
            history_timeline_name: $m->history_timeline_name,
            description: $m->description,
            is_active: $m->is_active,
            display_order: $m->display_order,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
