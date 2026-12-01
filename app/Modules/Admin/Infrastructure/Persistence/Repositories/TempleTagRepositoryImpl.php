<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleTag as TempleTagModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleTagRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;

class TempleTagRepositoryImpl implements TempleTagRepositoryInterface
{
    protected TempleTagModel $model;

    public function __construct(TempleTagModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleTagEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleTagModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleTagEntity $entity): TempleTagEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findByCode(string $code): TempleTagEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('TempleTag not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleTagEntity $entity): TempleTagEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
        $model->fill([
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleTag with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleTagModel $m): TempleTagEntity
    {
        return new TempleTagEntity(
            id: $m->id,
            code: $m->code,
            name: $m->name,
            slug: $m->slug,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
