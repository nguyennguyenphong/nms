<?php

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

class UpdateSecurityLogUseCase
{
    protected SecurityLogService $service;

    public function __construct(SecurityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): SecurityLogEntity
    {
        $existing = $this->service->findById($id);
        $entity = SecurityLogEntity::update(
            id: $existing->getId(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            event_type: isset($data['event_type']) ? $data['event_type'] : $existing->getEventType(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            location: isset($data['location']) ? $data['location'] : $existing->getLocation(),
            ip_address: isset($data['ip_address']) ? $data['ip_address'] : $existing->getIpAddress(),
            user_agent: isset($data['user_agent']) ? $data['user_agent'] : $existing->getUserAgent(),
            device: isset($data['device']) ? $data['device'] : $existing->getDevice(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            severity: isset($data['severity']) ? $data['severity'] : $existing->getSeverity()
        );

        return $this->service->update($entity);
    }
}
