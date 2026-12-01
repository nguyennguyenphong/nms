<?php

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;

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
