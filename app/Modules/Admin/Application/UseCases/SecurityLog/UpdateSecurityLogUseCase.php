<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

class UpdateSecurityLogUseCase extends BaseUseCase
{
    public function __construct(protected SecurityLogService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): SecurityLogEntity
    {
        $existing = $this->service->findById($id);
        $entity = SecurityLogEntity::update(
            id: $existing->getId(),
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            eventType: isset($data['event_type']) ? (string) $data['event_type'] : $existing->getEventType(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            location: isset($data['location']) ? (string) $data['location'] : $existing->getLocation(),
            ipAddress: isset($data['ip_address']) ? (string) $data['ip_address'] : $existing->getIpAddress(),
            userAgent: isset($data['user_agent']) ? (string) $data['user_agent'] : $existing->getUserAgent(),
            device: isset($data['device']) ? (string) $data['device'] : $existing->getDevice(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            severity: isset($data['severity']) ? (string) $data['severity'] : $existing->getSeverity()
        );

        return $this->service->update($entity);
    }
}
