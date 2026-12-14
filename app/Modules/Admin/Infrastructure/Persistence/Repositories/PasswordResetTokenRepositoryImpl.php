<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\PasswordResetToken as PasswordResetTokenModel;
use App\Modules\Admin\Application\Contracts\Repositories\PasswordResetTokenRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class PasswordResetTokenRepositoryImpl extends BaseRepository implements PasswordResetTokenRepositoryInterface
{
    protected PasswordResetTokenModel $model;

    public function __construct(PasswordResetTokenModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, PasswordResetTokenEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, PasswordResetTokenModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PasswordResetTokenModel $model): PasswordResetTokenEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(PasswordResetTokenEntity $entity): PasswordResetTokenEntity
    {
        $model = $this->model->create([
            'email' => $entity->getEmail(),
            'token' => $entity->getToken(),
            'expires_at' => $entity->getExpiresAt()?->toDateTimeString(),
            'used_at' => $entity->getUsedAt()?->toDateTimeString(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): PasswordResetTokenEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('PasswordResetToken not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(PasswordResetTokenEntity $entity): PasswordResetTokenEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'email' => $entity->getEmail(),
            'token' => $entity->getToken(),
            'expires_at' => $entity->getExpiresAt()?->toDateTimeString(),
            'used_at' => $entity->getUsedAt()?->toDateTimeString(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('PasswordResetToken with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PasswordResetTokenModel $model): PasswordResetTokenEntity
    {
        return new PasswordResetTokenEntity(
            id: $model->id,
            email: $model->email,
            token: $model->token,
            expires_at: $this->parseCarbon($model->expires_at),
            used_at: $this->parseCarbon($model->used_at),
            created_at: $this->parseCarbon($model->created_at)
        );
    }
}
