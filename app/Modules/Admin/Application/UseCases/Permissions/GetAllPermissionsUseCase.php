<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permissions\PermissionsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permissions;

class GetAllPermissionsUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionsService $service
    ) {}

    /**
     * @return array<int, Permissions>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
