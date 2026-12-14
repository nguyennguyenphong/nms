<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ActivityLog as ActivityLogModel;
use App\Modules\Admin\Application\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class ActivityLogRepositoryImpl extends BaseRepository implements ActivityLogRepositoryInterface
{
    protected ActivityLogModel $model;

    public function __construct(ActivityLogModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, ActivityLogEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, ActivityLogModel> $models */
        $models = $this->model->query()
            ->orderBy('updated_at', 'desc')
            ->get();

        return $models
            ->map(fn (ActivityLogModel $model): ActivityLogEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(ActivityLogEntity $entity): ActivityLogEntity
    {
        $model = $this->model->create([
            'user_id' => $entity->getUserId(),
            'action' => $entity->getAction(),
            'model_type' => $entity->getModelType(),
            'model_name' => $entity->getModelName(),
            'record_id' => $entity->getRecordId(),
            'description' => $entity->getDescription(),
            'old_values' => $entity->getOldValues(),
            'new_values' => $entity->getNewValues(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'status' => $entity->getStatus(),
            'error_message' => $entity->getErrorMessage(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): ActivityLogEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('ActivityLog not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(ActivityLogEntity $entity): ActivityLogEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'user_id' => $entity->getUserId(),
            'action' => $entity->getAction(),
            'model_type' => $entity->getModelType(),
            'model_name' => $entity->getModelName(),
            'record_id' => $entity->getRecordId(),
            'description' => $entity->getDescription(),
            'old_values' => $entity->getOldValues(),
            'new_values' => $entity->getNewValues(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'status' => $entity->getStatus(),
            'error_message' => $entity->getErrorMessage(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('ActivityLog with identifier not found');
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(array $data): void
    {
        $this->model->create([
            'user_id' => $data['user_id'] ?? null,
            'username_snapshot' => $data['username_snapshot'] ?? null,
            'role_code_snapshot' => $data['role_code_snapshot'] ?? null,
            'impersonated_by' => $data['impersonated_by'] ?? null,
            'module' => $data['module'] ?? 'SYSTEM',
            'subsystem' => $data['subsystem'] ?? null,
            'action' => $data['action'] ?? 'unknown',
            'severity' => $data['severity'] ?? 'INFO',
            'model_type' => $data['model_type'] ?? $data['loggable_type'] ?? null,
            'model_name' => $data['model_name'] ?? null,
            'table_name' => $data['table_name'] ?? null,
            'record_id' => $data['record_id'] ?? $data['loggable_id'] ?? 0,
            'target_summary' => $data['target_summary'] ?? null,
            'description' => $data['description'] ?? null,
            'old_values' => $data['old_values'] ?? null,
            'new_values' => $data['new_values'] ?? null,
            'diff_data' => $data['diff_data'] ?? null,
            'changed_fields' => $data['changed_fields'] ?? [],
            'ip_address' => $data['ip_address'] ?? null,
            'ip_country' => $data['ip_country'] ?? null,
            'user_agent' => $data['user_agent'] ?? null,
            'client_type' => $data['client_type'] ?? 'WEB',
            'session_id' => $data['session_id'] ?? null,
            'device_id' => $data['device_id'] ?? null,
            'request_id' => $data['request_id'] ?? null,
            'trace_id' => $data['trace_id'] ?? null,
            'span_id' => $data['span_id'] ?? null,
            'method' => $data['method'] ?? null,
            'url' => $data['url'] ?? null,
            'query_params' => $data['query_params'] ?? [],
            'status_code' => $data['status_code'] ?? null,
            'duration_ms' => $data['duration_ms'] ?? null,
            'status' => $data['status'] ?? 1,
            'is_security_event' => (bool) ($data['is_security_event'] ?? false),
            'error_message' => $data['error_message'] ?? null,
            'stack_trace' => $data['stack_trace'] ?? null,
            'reason' => $data['reason'] ?? null,
            'approved_by' => $data['approved_by'] ?? null,
            'metadata' => $data['metadata'] ?? [],
        ]);
    }

    private function mapToEntity(ActivityLogModel $model): ActivityLogEntity
    {
        return new ActivityLogEntity(
            id: $model->id,
            user_id: $model->user_id,
            action: $model->action,
            model_type: $model->model_type,
            model_name: $model->model_name,
            record_id: $model->record_id,
            description: $model->description,
            old_values: $model->old_values,
            new_values: $model->new_values,
            ip_address: $model->ip_address,
            user_agent: $model->user_agent,
            status: $model->status,
            error_message: $model->error_message,
            created_at: $this->parseCarbon($model->created_at)
        );
    }
}
