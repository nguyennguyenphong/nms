<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

class UpdatePermissionUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PermissionEntity
    {
        throw new \Exception('Entity cannot be identified for update');
        $entity = PermissionEntity::update(

        );

        return $this->service->update($entity);
    }
}
