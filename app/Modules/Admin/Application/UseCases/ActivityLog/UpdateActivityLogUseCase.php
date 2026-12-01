<?php

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;

class UpdateActivityLogUseCase
{
    protected ActivityLogService $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): ActivityLogEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = ActivityLogEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            action: isset($data['action']) ? $data['action'] : $existing->getAction(),
            model_type: isset($data['model_type']) ? $data['model_type'] : $existing->getModelType(),
            model_name: isset($data['model_name']) ? $data['model_name'] : $existing->getModelName(),
            record_id: isset($data['record_id']) ? $data['record_id'] : $existing->getRecordId(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            old_values: isset($data['old_values']) ? $data['old_values'] : $existing->getOldValues(),
            new_values: isset($data['new_values']) ? $data['new_values'] : $existing->getNewValues(),
            ip_address: isset($data['ip_address']) ? $data['ip_address'] : $existing->getIpAddress(),
            user_agent: isset($data['user_agent']) ? $data['user_agent'] : $existing->getUserAgent(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            error_message: isset($data['error_message']) ? $data['error_message'] : $existing->getErrorMessage()
        );

        return $this->service->update($entity);
    }
}
