<?php

namespace App\Admin\Application\UseCases\TempleTag;

use App\Admin\Domain\Entities\TempleTag as TempleTagEntity;
use App\Admin\Services\TempleTag\TempleTagService;

class GetTempleTagDetailUseCase
{
    protected TempleTagService $service;

    public function __construct(TempleTagService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleTagEntity
    {
        return $this->service->findByCode($code);
    }
}
