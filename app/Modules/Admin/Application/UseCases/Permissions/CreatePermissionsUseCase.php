<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

class CreatePermissionsUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PermissionEntity
    {
        $authId = $this->resolveAuthId();

        $entity = PermissionEntity::create(
            permissionName: isset($data['permission_name']) ? (string) $data['permission_name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            resource: isset($data['resource']) ? (string) $data['resource'] : null,
            action: isset($data['action']) ? (string) $data['action'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
