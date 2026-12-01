<?php

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;
use Illuminate\Support\Facades\Auth;

class CreateRoleUserUseCase
{
    protected RoleUserService $service;

    public function __construct(RoleUserService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): RoleUserEntity
    {
        $entity = RoleUserEntity::create(
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            role_id: isset($data['role_id']) ? $data['role_id'] : null,
            assigned_at: isset($data['assigned_at']) ? $data['assigned_at'] : null,
            assigned_by: isset($data['assigned_by']) ? $data['assigned_by'] : null,
            revoked_at: isset($data['revoked_at']) ? $data['revoked_at'] : null,
            revoked_by: isset($data['revoked_by']) ? $data['revoked_by'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
