<?php

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\DTOs\UserSession\CreateUserSessionDTO;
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
        $dto = CreateUserSessionDTO::fromArray($data);
        $entity = UserSessionEntity::create(
            id: $dto->id,
            user_id: $dto->user_id,
            ip_address: $dto->ip_address,
            user_agent: $dto->user_agent,
            payload: $dto->payload,
            last_activity: $dto->last_activity,
            device: $dto->device,
            expires_at: $dto->expires_at,
            revoked_at: $dto->revoked_at
        );

        return $this->service->create($entity);
    }
}
