<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ActivityLog;

use App\Modules\Admin\Application\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;
use App\Modules\Admin\Infrastructure\Jobs\LogActivityJob;
use App\Modules\Common\Infrastructure\Support\Audit\AuditContextResolver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ActivityLogService extends BaseService
{
    public function __construct(
        protected ActivityLogRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, ActivityLogEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function findById(int $id): ActivityLogEntity
    {
        return $this->repository->findById($id);
    }

    public function create(ActivityLogEntity $entity): ActivityLogEntity
    {
        return $this->repository->create($entity);
    }

    public function update(ActivityLogEntity $entity): ActivityLogEntity
    {
        return $this->repository->update($entity);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Log system activity to the asynchronous queue job with full enterprise context.
     *
     * @param  array<string, mixed>  $old
     * @param  array<string, mixed>  $new
     * @param  array<string, mixed>  $context
     */
    public function log(string $action, ?object $model, array $old = [], array $new = [], array $context = []): void
    {
        $sanitizedOld = AuditContextResolver::sanitizeArray($old);
        $sanitizedNew = AuditContextResolver::sanitizeArray($new);
        $diff = AuditContextResolver::computeDiff($old, $new);

        $ctx = AuditContextResolver::resolve($context);
        $modelClass = $model ? get_class($model) : null;
        $tableName = $model instanceof Model ? $model->getTable() : ($context['table_name'] ?? null);
        $severity = $context['severity'] ?? $this->resolveDefaultSeverity($action, $context['error_message'] ?? null);
        $fallbackFields = $sanitizedNew !== [] ? array_keys($sanitizedNew) : [];
        $changedFields = $diff !== [] ? array_keys($diff) : $fallbackFields;

        $data = [
            ...$ctx,
            'module' => $context['module'] ?? ($model ? Str::upper(Str::snake(class_basename($model))) : 'SYSTEM'),
            'subsystem' => $context['subsystem'] ?? ($tableName ? Str::upper($tableName) : null),
            'action' => $action,
            'severity' => $severity,
            'model_type' => $modelClass,
            'model_name' => $model ? class_basename($model) : ($context['model_name'] ?? 'System'),
            'table_name' => $tableName,
            'record_id' => $model?->id ?? ($context['record_id'] ?? 0),
            'target_summary' => $context['target_summary'] ?? $this->resolveTargetSummary($model),
            'description' => $context['description'] ?? $this->generateDescription($action, $model),
            'old_values' => $sanitizedOld !== [] ? $sanitizedOld : null,
            'new_values' => $sanitizedNew !== [] ? $sanitizedNew : null,
            'diff_data' => $diff !== [] ? $diff : null,
            'changed_fields' => $changedFields,
            'status_code' => $context['status_code'] ?? 200,
            'status' => $context['status'] ?? 1,
            'is_security_event' => (bool) ($context['is_security_event'] ?? false),
            'error_message' => $context['error_message'] ?? null,
            'stack_trace' => $context['stack_trace'] ?? null,
            'reason' => $context['reason'] ?? null,
            'approved_by' => $context['approved_by'] ?? null,
        ];

        LogActivityJob::dispatch($data);
    }

    private function resolveDefaultSeverity(string $action, ?string $errorMessage): string
    {
        if ($errorMessage !== null && $errorMessage !== '') {
            return 'ERROR';
        }

        return match (Str::lower($action)) {
            'delete', 'force_delete' => 'WARNING',
            default => 'INFO',
        };
    }

    private function resolveTargetSummary(?object $model): ?string
    {
        if ($model === null) {
            return 'System Action';
        }

        foreach (['title', 'retreat_name', 'event_category_name', 'retreat_category_name', 'username', 'email'] as $attr) {
            if (isset($model->{$attr}) && is_string($model->{$attr}) && $model->{$attr} !== '') {
                return mb_substr(class_basename($model).': '.$model->{$attr}, 0, 255);
            }
        }

        return isset($model->id) ? class_basename($model).' #'.$model->id : class_basename($model);
    }

    private function generateDescription(string $action, ?object $model): string
    {
        $modelName = $model ? class_basename($model) : 'Hệ thống';
        $identifier = $model?->id ?? 'N/A';

        return match (Str::lower($action)) {
            'create' => "Đã tạo mới {$modelName} (ID: {$identifier})",
            'update' => "Đã cập nhật dữ liệu {$modelName} (ID: {$identifier})",
            'delete' => "Đã xóa {$modelName} (ID: {$identifier})",
            'restore' => "Đã khôi phục {$modelName} (ID: {$identifier})",
            default => "Thực hiện tác vụ [{$action}] trên {$modelName} (ID: {$identifier})",
        };
    }
}
