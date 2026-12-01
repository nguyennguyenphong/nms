<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Setting as SettingModel;
use App\Modules\Admin\Application\Contracts\Repositories\SettingRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class SettingRepositoryImpl implements SettingRepositoryInterface
{
    protected SettingModel $model;

    public function __construct(SettingModel $model)
    {
        $this->model = $model;
    }

    /** @return SettingEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, SettingModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (SettingModel $model): SettingEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(SettingEntity $entity): SettingEntity
    {
        $model = $this->model->create([
            'key_name' => $entity->getKeyName(),
            'value' => $entity->getValue(),
            'type' => $entity->getType(),
            'group_name' => $entity->getGroupName(),
            'description' => $entity->getDescription(),
            'is_encrypted' => $entity->getIsEncrypted(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): SettingEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('Setting not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(SettingEntity $entity): SettingEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'key_name' => $entity->getKeyName(),
            'value' => $entity->getValue(),
            'type' => $entity->getType(),
            'group_name' => $entity->getGroupName(),
            'description' => $entity->getDescription(),
            'is_encrypted' => $entity->getIsEncrypted(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Setting with identifier not found');
        }

        return true;
    }

    public function updateValueByKey(string $key, ?string $value): void
    {
        $this->model->query()->updateOrCreate(
            ['key_name' => $key],
            ['value' => $value]
        );
    }

    private function mapToEntity(SettingModel $m): SettingEntity
    {
        return new SettingEntity(
            id: $m->id,
            key_name: $m->key_name,
            value: $m->value,
            type: $m->type,
            group_name: $m->group_name,
            description: $m->description,
            is_encrypted: $m->is_encrypted,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
