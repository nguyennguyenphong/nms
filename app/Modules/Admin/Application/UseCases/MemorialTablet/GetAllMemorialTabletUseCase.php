<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MemorialTablet;

use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\MemorialTablet;

class GetAllMemorialTabletUseCase extends BaseUseCase
{
    public function __construct(
        protected MemorialTabletService $service
    ) {}

    /**
     * @return array<int, MemorialTablet>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
