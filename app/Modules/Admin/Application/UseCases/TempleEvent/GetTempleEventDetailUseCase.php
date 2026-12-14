<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;

class GetTempleEventDetailUseCase extends BaseUseCase
{
    public function __construct(protected TempleEventService $service) {}

    public function execute(int $id): TempleEventEntity
    {
        return $this->service->findById($id);
    }
}
