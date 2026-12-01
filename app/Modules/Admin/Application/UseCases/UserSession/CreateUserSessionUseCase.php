<?php

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;

class CreateUserSessionUseCase
{
    protected UserSessionService $service;

    public function __construct(UserSessionService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): UserSessionEntity
    {
        $entity = UserSessionEntity::create(
            session_token: isset($data['session_token']) ? $data['session_token'] : null,
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            ip_address: isset($data['ip_address']) ? $data['ip_address'] : null,
            user_agent: isset($data['user_agent']) ? $data['user_agent'] : null,
            device: isset($data['device']) ? $data['device'] : null,
            last_activity_at: isset($data['last_activity_at']) ? $data['last_activity_at'] : null,
            expires_at: isset($data['expires_at']) ? $data['expires_at'] : null,
            revoked_at: isset($data['revoked_at']) ? $data['revoked_at'] : null
        );

        return $this->service->create($entity);
    }
}
