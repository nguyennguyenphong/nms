<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

class CreateSecurityLogUseCase extends BaseUseCase
{
    public function __construct(protected SecurityLogService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): SecurityLogEntity
    {
        $entity = SecurityLogEntity::create(
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            eventType: isset($data['event_type']) ? (string) $data['event_type'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
            ipAddress: isset($data['ip_address']) ? (string) $data['ip_address'] : null,
            userAgent: isset($data['user_agent']) ? (string) $data['user_agent'] : null,
            device: isset($data['device']) ? (string) $data['device'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            severity: isset($data['severity']) ? (string) $data['severity'] : null
        );

        return $this->service->create($entity);
    }
}
