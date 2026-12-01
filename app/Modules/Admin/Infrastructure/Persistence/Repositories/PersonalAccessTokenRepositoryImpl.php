<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\PersonalAccessToken as PersonalAccessTokenModel;
use App\Modules\Admin\Application\Contracts\Repositories\PersonalAccessTokenRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class PersonalAccessTokenRepositoryImpl implements PersonalAccessTokenRepositoryInterface
{
    protected PersonalAccessTokenModel $model;

    public function __construct(PersonalAccessTokenModel $model)
    {
        $this->model = $model;
    }

    /** @return PersonalAccessTokenEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, PersonalAccessTokenModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PersonalAccessTokenModel $model): PersonalAccessTokenEntity =>
                $this->mapToEntity($model)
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

    private function mapToEntity(PersonalAccessTokenModel $m): PersonalAccessTokenEntity
    {
        return new PersonalAccessTokenEntity(
            id: $m->id,
            tokenable_type: $m->tokenable_type,
            tokenable_id: $m->tokenable_id,
            name: $m->name,
            token_hash: $m->token_hash,
            abilities: $m->abilities,
            last_used_at: $m->last_used_at ? Carbon::parse($m->last_used_at) : null,
            expires_at: $m->expires_at ? Carbon::parse($m->expires_at) : null,
            revoked_at: $m->revoked_at ? Carbon::parse($m->revoked_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null
        );
    }
}
