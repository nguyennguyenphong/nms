<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;
use Carbon\Carbon;

class UpdateUserSessionUseCase extends BaseUseCase
{
    public function __construct(
        protected UserSessionService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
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
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            ipAddress: isset($data['ip_address']) ? (string) $data['ip_address'] : $existing->getIpAddress(),
            userAgent: isset($data['user_agent']) ? (string) $data['user_agent'] : $existing->getUserAgent(),
            payload: isset($data['payload']) ? (string) $data['payload'] : $existing->getPayload(),
            lastActivity: $lastActivity,
            device: isset($data['device']) ? (string) $data['device'] : $existing->getDevice(),
            expiresAt: ! empty($data['expires_at']) ? Carbon::parse($data['expires_at']) : $existing->getExpiresAt(),
            revokedAt: ! empty($data['revoked_at']) ? Carbon::parse($data['revoked_at']) : $existing->getRevokedAt()
        );

        return $this->service->update($entity);
    }
}
