<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

class GetPermissionModelDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionModelService $service
    ) {}

    public function execute(int $id): PermissionModelEntity
    {
        return $this->service->findById($id);
    }
}
