<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\UserSession as UserSessionModel;
use App\Modules\Admin\Application\Contracts\Repositories\UserSessionRepositoryInterface;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;

class UserSessionRepositoryImpl implements UserSessionRepositoryInterface
{
    protected UserSessionModel $model;

    public function __construct(UserSessionModel $model)
    {
        $this->model = $model;
    }

    /** @return UserSessionEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (UserSessionModel $m) => $this->mapToEntity($m))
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

    private function mapToEntity(UserSessionModel $m): UserSessionEntity
    {
        return new UserSessionEntity(
            id: $m->id,
            user_id: $m->user_id,
            ip_address: $m->ip_address,
            user_agent: $m->user_agent,
            payload: $m->payload,
            last_activity: (int) $m->last_activity,
            device: $m->device,
            expires_at: $m->expires_at ? Carbon::parse($m->expires_at) : null,
            revoked_at: $m->revoked_at ? Carbon::parse($m->revoked_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null
        );
    }
}
