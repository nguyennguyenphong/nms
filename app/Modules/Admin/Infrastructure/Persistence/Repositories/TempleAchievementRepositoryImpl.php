<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\TempleAchievementRepositoryInterface;
use App\Models\TempleAchievement as TempleAchievementModel;
use Carbon\Carbon;

class TempleAchievementRepositoryImpl implements TempleAchievementRepositoryInterface
{
    protected TempleAchievementModel $model;

    public function __construct(TempleAchievementModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleAchievementEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleAchievementModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleAchievementEntity $entity): TempleAchievementEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
            'achievement_name' => $entity->getAchievementName(),
            'achievement_image' => $entity->getAchievementImage(),
            'achievement_icon' => $entity->getAchievementIcon(),
            'achievement_icon_color' => $entity->getAchievementIconColor(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findByCode(string $code): TempleAchievementEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('TempleAchievement not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleAchievementEntity $entity): TempleAchievementEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
        $model->fill([
            'achievement_name' => $entity->getAchievementName(),
            'achievement_image' => $entity->getAchievementImage(),
            'achievement_icon' => $entity->getAchievementIcon(),
            'achievement_icon_color' => $entity->getAchievementIconColor(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleAchievement with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleAchievementModel $m): TempleAchievementEntity
    {
        return new TempleAchievementEntity(
            id: $m->id,
            code: $m->code,
            achievement_name: $m->achievement_name,
            achievement_image: $m->achievement_image,
            achievement_icon: $m->achievement_icon,
            achievement_icon_color: $m->achievement_icon_color,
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
