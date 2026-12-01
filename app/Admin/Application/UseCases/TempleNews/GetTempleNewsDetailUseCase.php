<?php

namespace App\Admin\Application\UseCases\TempleNews;

use App\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Admin\Services\TempleNews\TempleNewsService;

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
