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
            'session_token' => $entity->getSessionToken(),
            'user_id' => $entity->getUserId(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'device' => $entity->getDevice(),
            'last_activity_at' => $entity->getLastActivityAt()?->toDateString(),
            'expires_at' => $entity->getExpiresAt()?->toDateString(),
            'revoked_at' => $entity->getRevokedAt()?->toDateString(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): UserSessionEntity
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
            'session_token' => $entity->getSessionToken(),
            'user_id' => $entity->getUserId(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'device' => $entity->getDevice(),
            'last_activity_at' => $entity->getLastActivityAt()?->toDateString(),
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
            throw new NotFoundException('UserSession with identifier not found');
        }

        return true;
    }

    private function mapToEntity(UserSessionModel $m): UserSessionEntity
    {
        return new UserSessionEntity(
            id: $m->id,
            session_token: $m->session_token,
            user_id: $m->user_id,
            ip_address: $m->ip_address,
            user_agent: $m->user_agent,
            device: $m->device,
            last_activity_at: $m->last_activity_at ? Carbon::parse($m->last_activity_at) : null,
            expires_at: $m->expires_at ? Carbon::parse($m->expires_at) : null,
            revoked_at: $m->revoked_at ? Carbon::parse($m->revoked_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null
        );
    }
}
