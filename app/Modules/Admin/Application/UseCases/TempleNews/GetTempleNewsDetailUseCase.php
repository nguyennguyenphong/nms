<?php

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;

class GetTempleNewsDetailUseCase
{
    protected TempleNewsService $service;

    public function __construct(TempleNewsService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleNewsEntity
    {
        return $this->service->findByCode($code);
    }
}
