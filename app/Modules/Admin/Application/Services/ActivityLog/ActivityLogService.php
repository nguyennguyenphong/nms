<?php

namespace App\Modules\Admin\Application\Services\ActivityLog;

use App\Modules\Admin\Application\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;
use App\Modules\Admin\Infrastructure\Jobs\LogActivityJob;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public function __construct(
        protected ActivityLogRepositoryInterface $repository
    ) {}

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function findByCode(string $code): ActivityLogEntity
    {
        return $this->repository->findByCode($code);
    }

    public function create(ActivityLogEntity $entity): ActivityLogEntity
    {
        return $this->repository->create($entity);
    }

    public function update(ActivityLogEntity $entity): ActivityLogEntity
    {
        return $this->repository->update($entity);
    }

    public function delete(string $code): bool
    {
        return $this->repository->delete($code);
    }

    /**
     * Log system activity to the asynchronous queue job.
     */
    public function log(string $action, ?object $model, array $old = [], array $new = []): void
    {
        $data = [
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'record_id' => $model?->id ?? 0,
            'description' => $this->generateDescription($action, $model),
            'old_values' => ! empty($old) ? $old : null,
            'new_values' => ! empty($new) ? $new : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => 1, // Mặc định 1: success
            'error_message' => null,
        ];

        // Pushing a clean data array directly into the queue immediately releases the request.
        LogActivityJob::dispatch($data);
    }

    /**
     * Automatically generate administrator-friendly (Human-readable) description strings.
     */
    private function generateDescription(string $action, ?object $model): string
    {
        $modelName = $model ? class_basename($model) : 'Hệ thống';
        $identifier = $model?->id ?? 'N/A';

        return match ($action) {
            'create' => "Đã tạo mới nhân tố {$modelName} (ID: {$identifier})",
            'update' => "Đã cập nhật thay đổi dữ liệu {$modelName} (ID: {$identifier})",
            'delete' => "Đã thực hiện xóa {$modelName} (ID: {$identifier})",
            'restore' => "Đã khôi phục trạng thái {$modelName} (ID: {$identifier})",
            default => "Thực hiện tác vụ [{$action}] trên phân hệ {$modelName} (ID: {$identifier})",
        };
    }
}
