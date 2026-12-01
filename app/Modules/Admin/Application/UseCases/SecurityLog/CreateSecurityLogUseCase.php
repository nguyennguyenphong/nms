<?php

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

class CreateSecurityLogUseCase
{
    protected SecurityLogService $service;

    public function __construct(SecurityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): SecurityLogEntity
    {
        $entity = SecurityLogEntity::create(
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            event_type: isset($data['event_type']) ? $data['event_type'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            location: isset($data['location']) ? $data['location'] : null,
            ip_address: isset($data['ip_address']) ? $data['ip_address'] : null,
            user_agent: isset($data['user_agent']) ? $data['user_agent'] : null,
            device: isset($data['device']) ? $data['device'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            severity: isset($data['severity']) ? $data['severity'] : null
        );

        return $this->service->create($entity);
    }
}
