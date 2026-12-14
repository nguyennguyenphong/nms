<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MemorialTablet;

use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteMemorialTabletUseCase extends BaseUseCase
{
    public function __construct(
        protected MemorialTabletService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
