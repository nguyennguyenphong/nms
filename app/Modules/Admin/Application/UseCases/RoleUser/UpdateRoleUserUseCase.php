<?php

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;
use Illuminate\Support\Facades\Auth;

class UpdateRoleUserUseCase
{
    protected RoleUserService $service;

    public function __construct(RoleUserService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): RoleUserEntity
    {
        $existing = $this->service->findById($id);
        $entity = RoleUserEntity::update(
            id: $existing->getId(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            role_id: isset($data['role_id']) ? $data['role_id'] : $existing->getRoleId(),
            assigned_at: isset($data['assigned_at']) ? $data['assigned_at'] : $existing->getAssignedAt(),
            assigned_by: isset($data['assigned_by']) ? $data['assigned_by'] : $existing->getAssignedBy(),
            revoked_at: isset($data['revoked_at']) ? $data['revoked_at'] : $existing->getRevokedAt(),
            revoked_by: isset($data['revoked_by']) ? $data['revoked_by'] : $existing->getRevokedBy(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
