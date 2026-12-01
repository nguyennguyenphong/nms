<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleHero as TempleHeroModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHeroRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class TempleHeroRepositoryImpl implements TempleHeroRepositoryInterface
{
    protected TempleHeroModel $model;

    public function __construct(TempleHeroModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleHeroEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, TempleHeroModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleHeroModel $model): TempleHeroEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(TempleHeroEntity $entity): TempleHeroEntity
    {
        $model = $this->model->create([
            'menu_id' => $entity->getMenuId(),
            'display_type' => $entity->getDisplayType(),
            'title' => $entity->getTitle(),
            'description' => $entity->getDescription(),
            'background_image' => $entity->getBackgroundImage(),
            'background_color' => $entity->getBackgroundColor(),
            'text_color' => $entity->getTextColor(),
            'source_type' => $entity->getSourceType(),
            'source_limit' => $entity->getSourceLimit(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleHeroEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleHero not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleHeroEntity $entity): TempleHeroEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'menu_id' => $entity->getMenuId(),
            'display_type' => $entity->getDisplayType(),
            'title' => $entity->getTitle(),
            'description' => $entity->getDescription(),
            'background_image' => $entity->getBackgroundImage(),
            'background_color' => $entity->getBackgroundColor(),
            'text_color' => $entity->getTextColor(),
            'source_type' => $entity->getSourceType(),
            'source_limit' => $entity->getSourceLimit(),
            'is_active' => $entity->getIsActive(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleHero with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleHeroModel $m): TempleHeroEntity
    {
        return new TempleHeroEntity(
            id: $m->id,
            menu_id: $m->menu_id,
            display_type: $m->display_type,
            title: $m->title,
            description: $m->description,
            background_image: $m->background_image,
            background_color: $m->background_color,
            text_color: $m->text_color,
            source_type: $m->source_type,
            source_limit: $m->source_limit,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
