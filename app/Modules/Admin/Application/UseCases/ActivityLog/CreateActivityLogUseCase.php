<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;

class CreateActivityLogUseCase extends BaseUseCase
{
    public function __construct(protected ActivityLogService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): ActivityLogEntity
    {
        $entity = ActivityLogEntity::create(
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            action: isset($data['action']) ? (string) $data['action'] : null,
            modelType: isset($data['model_type']) ? (string) $data['model_type'] : null,
            modelName: isset($data['model_name']) ? (string) $data['model_name'] : null,
            recordId: isset($data['record_id']) ? (int) $data['record_id'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            oldValues: isset($data['old_values']) ? (array) $data['old_values'] : null,
            newValues: isset($data['new_values']) ? (array) $data['new_values'] : null,
            ipAddress: isset($data['ip_address']) ? (string) $data['ip_address'] : null,
            userAgent: isset($data['user_agent']) ? (string) $data['user_agent'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            errorMessage: isset($data['error_message']) ? (string) $data['error_message'] : null
        );

        return $this->service->create($entity);
    }
}
