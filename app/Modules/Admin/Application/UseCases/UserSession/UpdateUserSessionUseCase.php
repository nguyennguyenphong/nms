<?php

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;
use Carbon\Carbon;

class UpdateUserSessionUseCase
{
    protected UserSessionService $service;

    public function __construct(UserSessionService $service)
    {
        $this->service = $service;
    }

    public function execute(string $id, array $data): UserSessionEntity
    {
        $existing = $this->service->findById($id);
        $lastActivity = $existing->getLastActivity();
        if (array_key_exists('last_activity', $data) && $data['last_activity'] !== null) {
            $lastActivity = (int) $data['last_activity'];
        } elseif (! empty($data['last_activity_at'])) {
            $lastActivity = Carbon::parse($data['last_activity_at'])->timestamp;
        }

        $entity = UserSessionEntity::update(
            id: $existing->getId(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            ip_address: isset($data['ip_address']) ? $data['ip_address'] : $existing->getIpAddress(),
            user_agent: isset($data['user_agent']) ? $data['user_agent'] : $existing->getUserAgent(),
            payload: isset($data['payload']) ? (string) $data['payload'] : $existing->getPayload(),
            last_activity: $lastActivity,
            device: isset($data['device']) ? $data['device'] : $existing->getDevice(),
            expires_at: ! empty($data['expires_at']) ? Carbon::parse($data['expires_at']) : $existing->getExpiresAt(),
            revoked_at: ! empty($data['revoked_at']) ? Carbon::parse($data['revoked_at']) : $existing->getRevokedAt()
        );

        return $this->service->update($entity);
    }
}
