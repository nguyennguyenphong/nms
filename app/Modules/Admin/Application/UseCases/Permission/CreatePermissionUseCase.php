<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

class CreatePermissionUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PermissionEntity
    {
        $entity = PermissionEntity::create(

        );

        return $this->service->create($entity);
    }
}
