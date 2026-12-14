<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;

class CreateRoleUserUseCase extends BaseUseCase
{
    public function __construct(protected RoleUserService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): RoleUserEntity
    {
        $authId = $this->resolveAuthId();

        $entity = RoleUserEntity::create(
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            roleId: isset($data['role_id']) ? (int) $data['role_id'] : null,
            assignedAt: isset($data['assigned_at']) ? $data['assigned_at'] : null,
            assignedBy: isset($data['assigned_by']) ? (int) $data['assigned_by'] : null,
            revokedAt: isset($data['revoked_at']) ? $data['revoked_at'] : null,
            revokedBy: isset($data['revoked_by']) ? (int) $data['revoked_by'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
