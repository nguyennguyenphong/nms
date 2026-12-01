<?php

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Domain\Entities\TempleTag;

class GetAllTempleTagUseCase
{
    protected TempleTagService $service;

    public function __construct(TempleTagService $service)
    {
        $this->service = $service;
    }

    /** @return TempleTag[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
