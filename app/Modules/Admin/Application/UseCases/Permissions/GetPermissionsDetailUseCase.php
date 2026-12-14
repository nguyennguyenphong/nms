<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permissions\PermissionsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permissions as PermissionsEntity;

class GetPermissionsDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionsService $service
    ) {}

    public function execute(int $id): PermissionsEntity
    {
        return $this->service->findById($id);
    }
}
