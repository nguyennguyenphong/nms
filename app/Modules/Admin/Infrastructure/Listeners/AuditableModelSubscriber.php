<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Listeners;

use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\SecurityLog;
use App\Models\User;
use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Events\Dispatcher;

class AuditableModelSubscriber
{
    /**
     * Models that must never trigger recursive audit logging.
     *
     * @var list<class-string<Model>>
     */
    private const EXCLUDED_MODELS = [
        ActivityLog::class,
        SecurityLog::class,
    ];

    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly SecurityLogService $securityLogService,
        private readonly Dispatcher $dispatcher,
    ) {}

    public function handleCreated(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (! $model instanceof Model || $this->shouldSkipActivity($event, $model)) {
            return;
        }

        $this->activityLogService->log('create', $model, [], $model->toArray());
        $this->handleSecurityRelevantChange('create', $model, [], $model->toArray());
    }

    public function handleUpdated(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (! $model instanceof Model) {
            return;
        }

        $changes = $model->getChanges();
        unset($changes['updated_at'], $changes['remember_token']);

        if ($changes === []) {
            return;
        }

        $oldValues = array_intersect_key($model->getOriginal(), $changes);

        if (! $this->shouldSkipActivity($event, $model)) {
            $this->activityLogService->log('update', $model, $oldValues, $changes);
        }

        $this->handleSecurityRelevantChange('update', $model, $oldValues, $changes);
    }

    public function handleDeleted(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (! $model instanceof Model || $this->shouldSkipActivity($event, $model)) {
            return;
        }

        $this->activityLogService->log('delete', $model, $model->getOriginal(), []);
        $this->handleSecurityRelevantChange('delete', $model, $model->getOriginal(), []);
    }

    public function handleRestored(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (! $model instanceof Model || $this->shouldSkipActivity($event, $model)) {
            return;
        }

        $this->activityLogService->log('restore', $model, [], $model->toArray());
    }

    public function subscribe(Dispatcher $events): void
    {
        $events->listen('eloquent.created: *', [self::class, 'handleCreated']);
        $events->listen('eloquent.updated: *', [self::class, 'handleUpdated']);
        $events->listen('eloquent.deleted: *', [self::class, 'handleDeleted']);
        $events->listen('eloquent.restored: *', [self::class, 'handleRestored']);
    }

    private function shouldSkipActivity(string $eventName, Model $model): bool
    {
        if (in_array(get_class($model), self::EXCLUDED_MODELS, true)) {
            return true;
        }

        $rawListeners = $this->dispatcher->getRawListeners();

        return ! empty($rawListeners[$eventName]);
    }

    /**
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $changes
     */
    private function handleSecurityRelevantChange(string $action, Model $model, array $oldValues, array $changes): void
    {
        if ($model instanceof User && $action === 'update') {
            $this->logUserSecurityChanges($model, $oldValues, $changes);
        }

        if ($model instanceof Role || $model instanceof Permission || $model instanceof RoleUser || $model instanceof PermissionRole) {
            $this->logRbacSecurityChanges($action, $model, $oldValues, $changes);
        }
    }

    /**
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $changes
     */
    private function logUserSecurityChanges(User $user, array $oldValues, array $changes): void
    {
        if (array_key_exists('password', $changes)) {
            $this->securityLogService->log('password_change', [
                'user' => $user,
                'user_id' => $user->id,
                'target_account' => $user->username ?? $user->email,
                'action' => 'PASSWORD_CHANGE',
                'subsystem' => 'CREDENTIALS',
                'table_name' => 'users',
                'record_id' => $user->id,
                'severity' => 'WARNING',
                'status' => SecurityLog::STATUS_SUCCESS,
                'description' => 'Thay đổi mật khẩu tài khoản',
                'old_data' => $oldValues,
                'new_data' => $changes,
            ]);
        }

        if (array_key_exists('is_active', $changes) || array_key_exists('status', $changes)) {
            $this->securityLogService->log('account_status_change', [
                'user' => $user,
                'user_id' => $user->id,
                'target_account' => $user->username ?? $user->email,
                'action' => 'ACCOUNT_STATUS_CHANGE',
                'subsystem' => 'ACCESS_CONTROL',
                'table_name' => 'users',
                'record_id' => $user->id,
                'severity' => 'WARNING',
                'status' => SecurityLog::STATUS_SUCCESS,
                'description' => 'Thay đổi trạng thái kích hoạt tài khoản',
                'old_data' => $oldValues,
                'new_data' => $changes,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $changes
     */
    private function logRbacSecurityChanges(string $action, Model $model, array $oldValues, array $changes): void
    {
        $this->securityLogService->log('permission_change', [
            'action' => 'RBAC_'.strtoupper($action),
            'subsystem' => 'RBAC',
            'table_name' => $model->getTable(),
            'record_id' => $model->id ?? null,
            'severity' => 'WARNING',
            'status' => SecurityLog::STATUS_SUCCESS,
            'description' => 'Thay đổi cấu hình phân quyền ('.class_basename($model).')',
            'old_data' => $oldValues,
            'new_data' => $changes,
        ]);
    }
}
