<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\PersonalAccessToken as PersonalAccessTokenModel;
use App\Modules\Admin\Application\Contracts\Repositories\PersonalAccessTokenRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class PersonalAccessTokenRepositoryImpl extends BaseRepository implements PersonalAccessTokenRepositoryInterface
{
    protected PersonalAccessTokenModel $model;

    public function __construct(PersonalAccessTokenModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, PersonalAccessTokenEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, PersonalAccessTokenModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PersonalAccessTokenModel $model): PersonalAccessTokenEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity
    {
        $model = $this->model->create([
            'tokenable_type' => $entity->getTokenableType(),
            'tokenable_id' => $entity->getTokenableId(),
            'name' => $entity->getName(),
            'token_hash' => $entity->getTokenHash(),
            'abilities' => $entity->getAbilities(),
            'last_used_at' => $entity->getLastUsedAt()?->toDateString(),
            'expires_at' => $entity->getExpiresAt()?->toDateString(),
            'revoked_at' => $entity->getRevokedAt()?->toDateString(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): PersonalAccessTokenEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('PersonalAccessToken not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'tokenable_type' => $entity->getTokenableType(),
            'tokenable_id' => $entity->getTokenableId(),
            'name' => $entity->getName(),
            'token_hash' => $entity->getTokenHash(),
            'abilities' => $entity->getAbilities(),
            'last_used_at' => $entity->getLastUsedAt()?->toDateString(),
            'expires_at' => $entity->getExpiresAt()?->toDateString(),
            'revoked_at' => $entity->getRevokedAt()?->toDateString(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('PersonalAccessToken with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PersonalAccessTokenModel $model): PersonalAccessTokenEntity
    {
        return new PersonalAccessTokenEntity(
            id: $model->id,
            tokenable_type: $model->tokenable_type,
            tokenable_id: $model->tokenable_id,
            name: $model->name,
            token_hash: $model->token_hash,
            abilities: $model->abilities,
            last_used_at: $this->parseCarbon($model->last_used_at),
            expires_at: $this->parseCarbon($model->expires_at),
            revoked_at: $this->parseCarbon($model->revoked_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at)
        );
    }
}
