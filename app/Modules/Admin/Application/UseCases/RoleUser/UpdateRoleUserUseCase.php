<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;

class UpdateRoleUserUseCase extends BaseUseCase
{
    public function __construct(protected RoleUserService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): RoleUserEntity
    {
        $existing = $this->service->findById($id);
        $entity = RoleUserEntity::update(
            id: $existing->getId(),
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            roleId: isset($data['role_id']) ? (int) $data['role_id'] : $existing->getRoleId(),
            assignedAt: isset($data['assigned_at']) ? $data['assigned_at'] : $existing->getAssignedAt(),
            assignedBy: isset($data['assigned_by']) ? (int) $data['assigned_by'] : $existing->getAssignedBy(),
            revokedAt: isset($data['revoked_at']) ? $data['revoked_at'] : $existing->getRevokedAt(),
            revokedBy: isset($data['revoked_by']) ? (int) $data['revoked_by'] : $existing->getRevokedBy(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
