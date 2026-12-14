<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleEventUseCase extends BaseUseCase
{
    public function __construct(protected TempleEventService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
