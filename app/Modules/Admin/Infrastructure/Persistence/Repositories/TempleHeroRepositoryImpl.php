<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleHero as TempleHeroModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHeroRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class TempleHeroRepositoryImpl extends BaseRepository implements TempleHeroRepositoryInterface
{
    public function __construct(
        protected TempleHeroModel $model
    ) {}

    /**
     * @return array<int, TempleHeroEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleHeroModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleHeroModel $model): TempleHeroEntity => $this->mapToEntity($model))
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

    private function mapToEntity(TempleHeroModel $model): TempleHeroEntity
    {
        return new TempleHeroEntity(
            id: $model->id,
            menu_id: $model->menu_id,
            display_type: $model->display_type,
            title: $model->title,
            description: $model->description,
            background_image: $model->background_image,
            background_color: $model->background_color,
            text_color: $model->text_color,
            source_type: $model->source_type,
            source_limit: $model->source_limit,
            is_active: $model->is_active,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
