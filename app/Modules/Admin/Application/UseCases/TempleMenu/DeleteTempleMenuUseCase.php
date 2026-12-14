<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleMenuUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleMenuService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
