<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Faq as FaqModel;
use App\Modules\Admin\Application\Contracts\Repositories\FaqRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class FaqRepositoryImpl extends BaseRepository implements FaqRepositoryInterface
{
    protected FaqModel $model;

    public function __construct(FaqModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, FaqEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, FaqModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (FaqModel $model): FaqEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(FaqEntity $entity): FaqEntity
    {
        $model = $this->model->create([
            'category' => $entity->getCategory(),
            'question' => $entity->getQuestion(),
            'answer' => $entity->getAnswer(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): FaqEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Faq not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(FaqEntity $entity): FaqEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'category' => $entity->getCategory(),
            'question' => $entity->getQuestion(),
            'answer' => $entity->getAnswer(),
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
            throw new NotFoundException('Faq with identifier not found');
        }

        return true;
    }

    private function mapToEntity(FaqModel $model): FaqEntity
    {
        return new FaqEntity(
            id: $model->id,
            category: $model->category,
            question: $model->question,
            answer: $model->answer,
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
