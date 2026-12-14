<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionModel;

class GetAllPermissionModelUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionModelService $service
    ) {}

    /**
     * @return array<int, PermissionModel>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
