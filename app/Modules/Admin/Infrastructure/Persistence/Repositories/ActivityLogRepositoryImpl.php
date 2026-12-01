<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ActivityLog as ActivityLogModel;
use App\Modules\Admin\Application\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ActivityLogRepositoryImpl implements ActivityLogRepositoryInterface
{
    protected ActivityLogModel $model;

    public function __construct(ActivityLogModel $model)
    {
        $this->model = $model;
    }

    /** @return ActivityLogEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (ActivityLogModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(ActivityLogEntity $entity): ActivityLogEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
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

    public function findByCode(string $code): ActivityLogEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('ActivityLog not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(ActivityLogEntity $entity): ActivityLogEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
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

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('ActivityLog with identifier not found');
        }

        return true;
    }

    public function save(array $data): void
    {
        $this->model->create([
            'code' => $data['code'] ?? (string) Str::uuid7(),
            'user_id' => $data['user_id'] ?? null,
            'action' => $data['action'] ?? 'unknown',
            'model_type' => $data['model_type'] ?? $data['loggable_type'] ?? null,
            'model_name' => $data['model_name'] ?? null,
            'record_id' => $data['record_id'] ?? $data['loggable_id'] ?? 0,
            'description' => $data['description'] ?? null,
            'old_values' => $data['old_values'] ?? null,
            'new_values' => $data['new_values'] ?? null,
            'ip_address' => $data['ip_address'] ?? null,
            'user_agent' => $data['user_agent'] ?? null,
            'status' => $data['status'] ?? 1,
            'error_message' => $data['error_message'] ?? null,
        ]);
    }

    private function mapToEntity(ActivityLogModel $m): ActivityLogEntity
    {
        return new ActivityLogEntity(
            id: $m->id,
            code: $m->code,
            user_id: $m->user_id,
            action: $m->action,
            model_type: $m->model_type,
            model_name: $m->model_name,
            record_id: $m->record_id,
            description: $m->description,
            old_values: $m->old_values,
            new_values: $m->new_values,
            ip_address: $m->ip_address,
            user_agent: $m->user_agent,
            status: $m->status,
            error_message: $m->error_message,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null
        );
    }
}
