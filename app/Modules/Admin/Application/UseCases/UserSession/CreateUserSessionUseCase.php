<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\DTOs\UserSession\CreateUserSessionDTO;
use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;

class CreateUserSessionUseCase extends BaseUseCase
{
    public function __construct(
        protected UserSessionService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): UserSessionEntity
    {
        $dto = CreateUserSessionDTO::fromArray($data);
        $entity = UserSessionEntity::create(
            id: $dto->id,
            userId: $dto->userId,
            ipAddress: $dto->ipAddress,
            userAgent: $dto->userAgent,
            payload: $dto->payload,
            lastActivity: $dto->lastActivity,
            device: $dto->device,
            expiresAt: $dto->expiresAt,
            revokedAt: $dto->revokedAt
        );

        return $this->service->create($entity);
    }
}
