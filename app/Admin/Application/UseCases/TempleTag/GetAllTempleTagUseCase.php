<?php

namespace App\Admin\Application\UseCases\TempleTag;

use App\Admin\Domain\Entities\TempleTag;
use App\Admin\Services\TempleTag\TempleTagService;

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
