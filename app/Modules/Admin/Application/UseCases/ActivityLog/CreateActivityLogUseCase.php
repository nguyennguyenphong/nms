<?php

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;
use Illuminate\Support\Str;

class CreateActivityLogUseCase
{
    protected ActivityLogService $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): ActivityLogEntity
    {
        $entity = ActivityLogEntity::create(
            code: (string) Str::uuid7(),
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            action: isset($data['action']) ? $data['action'] : null,
            model_type: isset($data['model_type']) ? $data['model_type'] : null,
            model_name: isset($data['model_name']) ? $data['model_name'] : null,
            record_id: isset($data['record_id']) ? $data['record_id'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            old_values: isset($data['old_values']) ? $data['old_values'] : null,
            new_values: isset($data['new_values']) ? $data['new_values'] : null,
            ip_address: isset($data['ip_address']) ? $data['ip_address'] : null,
            user_agent: isset($data['user_agent']) ? $data['user_agent'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            error_message: isset($data['error_message']) ? $data['error_message'] : null
        );

        return $this->service->create($entity);
    }
}
