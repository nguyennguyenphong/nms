<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permissions\PermissionsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permissions as PermissionsEntity;

class UpdatePermissionsUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionsService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PermissionsEntity
    {
        $existing = $this->service->findById($id);
        $entity = PermissionsEntity::update(
            id: $existing->getId(),
            permission_name: isset($data['permission_name']) ? (string) $data['permission_name'] : $existing->getPermissionName(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            resource: isset($data['resource']) ? (string) $data['resource'] : $existing->getResource(),
            action: isset($data['action']) ? (string) $data['action'] : $existing->getAction(),
            is_active: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updated_by: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
