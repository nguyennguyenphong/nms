<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\UserSession as UserSessionModel;
use App\Modules\Admin\Application\Contracts\Repositories\UserSessionRepositoryInterface;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class UserSessionRepositoryImpl extends BaseRepository implements UserSessionRepositoryInterface
{
    protected UserSessionModel $model;

    public function __construct(UserSessionModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, UserSessionEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (UserSessionModel $model): UserSessionEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(UserSessionEntity $entity): UserSessionEntity
    {
        $model = $this->model->create([
            'id' => $entity->getId(),
            'user_id' => $entity->getUserId(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'payload' => $entity->getPayload(),
            'last_activity' => $entity->getLastActivity(),
            'device' => $entity->getDevice(),
            'expires_at' => $entity->getExpiresAt(),
            'revoked_at' => $entity->getRevokedAt(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(string $id): UserSessionEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('UserSession not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(UserSessionEntity $entity): UserSessionEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'user_id' => $entity->getUserId(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'payload' => $entity->getPayload(),
            'last_activity' => $entity->getLastActivity(),
            'device' => $entity->getDevice(),
            'expires_at' => $entity->getExpiresAt(),
            'revoked_at' => $entity->getRevokedAt(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(string $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('UserSession with identifier not found');
        }

        return true;
    }

    private function mapToEntity(UserSessionModel $model): UserSessionEntity
    {
        return new UserSessionEntity(
            id: $model->id,
            user_id: $model->user_id,
            ip_address: $model->ip_address,
            user_agent: $model->user_agent,
            payload: $model->payload,
            last_activity: (int) $model->last_activity,
            device: $model->device,
            expires_at: $this->parseCarbon($model->expires_at),
            revoked_at: $this->parseCarbon($model->revoked_at),
            created_at: $this->parseCarbon($model->created_at)
        );
    }
}
