<?php

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Domain\Entities\Permissions as PermissionsEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreatePermissionsUseCase
{
    protected PermissionService $service;

    public function __construct(PermissionsService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PermissionsEntity
    {
        $entity = PermissionsEntity::create(
            code: (string) Str::uuid7(),
            permission_name: isset($data['permission_name']) ? $data['permission_name'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            resource: isset($data['resource']) ? $data['resource'] : null,
            action: isset($data['action']) ? $data['action'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
