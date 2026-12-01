<?php

namespace App\Admin\Application\UseCases\TempleMedia;

use App\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use App\Admin\Services\TempleMedia\TempleMediaService;

class GetTempleMediaDetailUseCase
{
    protected TempleMediaService $service;

    public function __construct(TempleMediaService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleMediaEntity
    {
        return $this->service->findByCode($code);
    }
}
