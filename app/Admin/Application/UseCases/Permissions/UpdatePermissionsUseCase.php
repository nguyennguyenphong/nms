<?php

namespace App\Admin\Application\UseCases\Permissions;

use App\Admin\Domain\Entities\Permissions as PermissionsEntity;
use App\Admin\Services\Permissions\PermissionsService;
use Illuminate\Support\Facades\Auth;

class UpdatePermissionsUseCase
{
    protected PermissionsService $service;

    public function __construct(PermissionsService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): PermissionsEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = PermissionsEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            permission_name: isset($data['permission_name']) ? $data['permission_name'] : $existing->getPermissionName(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            resource: isset($data['resource']) ? $data['resource'] : $existing->getResource(),
            action: isset($data['action']) ? $data['action'] : $existing->getAction(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
