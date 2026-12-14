<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\SecurityLog as SecurityLogModel;
use App\Modules\Admin\Application\Contracts\Repositories\SecurityLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class SecurityLogRepositoryImpl extends BaseRepository implements SecurityLogRepositoryInterface
{
    public function __construct(
        protected SecurityLogModel $model
    ) {}

    /**
     * @return array<int, SecurityLogEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, SecurityLogModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (SecurityLogModel $model): SecurityLogEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(SecurityLogEntity $entity): SecurityLogEntity
    {
        $model = $this->model->create([
            'user_id' => $entity->getUserId(),
            'event_type' => $entity->getEventType(),
            'description' => $entity->getDescription(),
            'location' => $entity->getLocation(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'device' => $entity->getDevice(),
            'status' => $entity->getStatus(),
            'severity' => $entity->getSeverity(),
        ]);

        return $this->mapToEntity($model);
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
            'target_account' => $data['target_account'] ?? null,
            'module' => $data['module'] ?? 'AUTH',
            'subsystem' => $data['subsystem'] ?? null,
            'event_type' => $data['event_type'] ?? 'security_event',
            'action' => $data['action'] ?? null,
            'table_name' => $data['table_name'] ?? null,
            'record_id' => $data['record_id'] ?? null,
            'target_summary' => $data['target_summary'] ?? null,
            'description' => $data['description'] ?? null,
            'old_data' => $data['old_data'] ?? null,
            'new_data' => $data['new_data'] ?? null,
            'diff_data' => $data['diff_data'] ?? null,
            'changed_fields' => $data['changed_fields'] ?? [],
            'location' => $data['location'] ?? 'Unknown',
            'ip_address' => $data['ip_address'] ?? null,
            'ip_country' => $data['ip_country'] ?? null,
            'user_agent' => $data['user_agent'] ?? null,
            'client_type' => $data['client_type'] ?? 'WEB',
            'session_id' => $data['session_id'] ?? null,
            'device_id' => $data['device_id'] ?? null,
            'device' => $data['device'] ?? SecurityLogModel::DEVICE_LAPTOP,
            'request_id' => $data['request_id'] ?? null,
            'trace_id' => $data['trace_id'] ?? null,
            'span_id' => $data['span_id'] ?? null,
            'method' => $data['method'] ?? null,
            'url' => $data['url'] ?? null,
            'query_params' => $data['query_params'] ?? [],
            'status_code' => $data['status_code'] ?? null,
            'duration_ms' => $data['duration_ms'] ?? null,
            'status' => $data['status'] ?? SecurityLogModel::STATUS_SUCCESS,
            'severity' => $data['severity'] ?? 'INFO',
            'is_security_event' => (bool) ($data['is_security_event'] ?? true),
            'error_message' => $data['error_message'] ?? null,
            'stack_trace' => $data['stack_trace'] ?? null,
            'reason' => $data['reason'] ?? null,
            'approved_by' => $data['approved_by'] ?? null,
            'metadata' => $data['metadata'] ?? [],
        ]);
    }

    public function findById(int $id): SecurityLogEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('SecurityLog not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(SecurityLogEntity $entity): SecurityLogEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'user_id' => $entity->getUserId(),
            'event_type' => $entity->getEventType(),
            'description' => $entity->getDescription(),
            'location' => $entity->getLocation(),
            'ip_address' => $entity->getIpAddress(),
            'user_agent' => $entity->getUserAgent(),
            'device' => $entity->getDevice(),
            'status' => $entity->getStatus(),
            'severity' => $entity->getSeverity(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('SecurityLog with identifier not found');
        }

        return true;
    }

    private function mapToEntity(SecurityLogModel $model): SecurityLogEntity
    {
        return new SecurityLogEntity(
            id: $model->id,
            user_id: $model->user_id,
            event_type: $model->event_type,
            description: $model->description,
            location: $model->location,
            ip_address: $model->ip_address,
            user_agent: $model->user_agent,
            device: $model->device,
            status: $model->status,
            severity: $model->severity,
            created_at: $this->parseCarbon($model->created_at)
        );
    }
}
