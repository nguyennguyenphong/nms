<?php

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;

class UpdateUserSessionUseCase
{
    protected UserSessionService $service;

    public function __construct(UserSessionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): UserSessionEntity
    {
        $existing = $this->service->findById($id);
        $entity = UserSessionEntity::update(
            id: $existing->getId(),
            session_token: isset($data['session_token']) ? $data['session_token'] : $existing->getSessionToken(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            ip_address: isset($data['ip_address']) ? $data['ip_address'] : $existing->getIpAddress(),
            user_agent: isset($data['user_agent']) ? $data['user_agent'] : $existing->getUserAgent(),
            device: isset($data['device']) ? $data['device'] : $existing->getDevice(),
            last_activity_at: isset($data['last_activity_at']) ? $data['last_activity_at'] : $existing->getLastActivityAt(),
            expires_at: isset($data['expires_at']) ? $data['expires_at'] : $existing->getExpiresAt(),
            revoked_at: isset($data['revoked_at']) ? $data['revoked_at'] : $existing->getRevokedAt()
        );

        return $this->service->update($entity);
    }
}
