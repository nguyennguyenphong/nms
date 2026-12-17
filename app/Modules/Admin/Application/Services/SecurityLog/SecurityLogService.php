<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\SecurityLog;

use App\Models\SecurityLog as SecurityLogModel;
use App\Modules\Admin\Application\Contracts\Repositories\SecurityLogRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;
use App\Modules\Admin\Infrastructure\Jobs\LogSecurityJob;
use App\Modules\Common\Infrastructure\Support\Audit\AuditContextResolver;
use Illuminate\Support\Str;

class SecurityLogService extends BaseService
{
    public function __construct(
        protected SecurityLogRepositoryInterface $repository
    ) {}

    /** @return array<int, SecurityLogEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(SecurityLogEntity $entity): SecurityLogEntity
    {
        return $this->transaction(fn (): SecurityLogEntity => $this->repository->create($entity));
    }

    public function findById(int $id): SecurityLogEntity
    {
        return $this->repository->findById($id);
    }

    public function update(SecurityLogEntity $entity): SecurityLogEntity
    {
        return $this->transaction(fn (): SecurityLogEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * Dispatch an asynchronous security event log with full enterprise context.
     *
     * @param  array<string, mixed>  $context
     */
    public function log(string $eventType, array $context = []): void
    {
        $sanitizedOld = AuditContextResolver::sanitizeArray($context['old_data'] ?? []);
        $sanitizedNew = AuditContextResolver::sanitizeArray($context['new_data'] ?? []);
        $diff = AuditContextResolver::computeDiff($sanitizedOld, $sanitizedNew);

        $ctx = AuditContextResolver::resolve($context);
        $targetAccount = $context['target_account']
            ?? $ctx['username_snapshot']
            ?? null;
        $fallbackFields = $sanitizedNew !== [] ? array_keys($sanitizedNew) : [];
        $changedFields = $diff !== [] ? array_keys($diff) : $fallbackFields;

        $data = [
            ...$ctx,
            'target_account' => $targetAccount ? mb_substr((string) $targetAccount, 0, 255) : null,
            'module' => $context['module'] ?? 'AUTH',
            'subsystem' => $context['subsystem'] ?? 'SECURITY',
            'event_type' => $eventType,
            'action' => $context['action'] ?? Str::upper($eventType),
            'table_name' => $context['table_name'] ?? 'users',
            'record_id' => $context['record_id'] ?? $ctx['user_id'],
            'target_summary' => $context['target_summary'] ?? ($targetAccount ? "Account: {$targetAccount}" : null),
            'description' => $context['description'] ?? "Security event [{$eventType}]",
            'old_data' => $sanitizedOld !== [] ? $sanitizedOld : null,
            'new_data' => $sanitizedNew !== [] ? $sanitizedNew : null,
            'diff_data' => $diff !== [] ? $diff : null,
            'changed_fields' => $changedFields,
            'location' => $context['location'] ?? ($ctx['ip_country'] !== 'UNKNOWN' ? $ctx['ip_country'] : 'Unknown'),
            'status_code' => $context['status_code'] ?? 200,
            'status' => $context['status'] ?? SecurityLogModel::STATUS_SUCCESS,
            'severity' => $context['severity'] ?? 'INFO',
            'is_security_event' => true,
            'error_message' => $context['error_message'] ?? null,
            'stack_trace' => $context['stack_trace'] ?? null,
            'reason' => $context['reason'] ?? null,
            'approved_by' => $context['approved_by'] ?? null,
        ];

        LogSecurityJob::dispatch($data);
    }
}
