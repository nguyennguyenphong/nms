<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Setting as SettingModel;
use App\Modules\Admin\Application\Contracts\Repositories\SettingRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class SettingRepositoryImpl extends BaseRepository implements SettingRepositoryInterface
{
    public function __construct(
        protected SettingModel $model
    ) {}

    /**
     * @return array<int, SettingEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, SettingModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (SettingModel $model): SettingEntity => $this->mapToEntity($model))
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

    private function mapToEntity(SettingModel $model): SettingEntity
    {
        return new SettingEntity(
            id: $model->id,
            keyName: $model->key_name,
            value: $model->value,
            type: $model->type,
            groupName: $model->group_name,
            description: $model->description,
            isEncrypted: $model->is_encrypted,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
