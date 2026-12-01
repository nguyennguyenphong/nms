<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\FaqRepositoryInterface;
use App\Models\Faq as FaqModel;
use Carbon\Carbon;

class FaqRepositoryImpl implements FaqRepositoryInterface
{
    protected FaqModel $model;

    public function __construct(FaqModel $model)
    {
        $this->model = $model;
    }

    /** @return FaqEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (FaqModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(FaqEntity $entity): FaqEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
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

    public function findByCode(string $code): FaqEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('Faq not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(FaqEntity $entity): FaqEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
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

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Faq with identifier not found');
        }

        return true;
    }

    private function mapToEntity(FaqModel $m): FaqEntity
    {
        return new FaqEntity(
            id: $m->id,
            code: $m->code,
            category: $m->category,
            question: $m->question,
            answer: $m->answer,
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
