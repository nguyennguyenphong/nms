<?php

namespace App\Admin\Application\UseCases\TempleNews;

use App\Admin\Services\TempleNews\TempleNewsService;

class DeleteTempleNewsUseCase
{
    protected TempleNewsService $service;

    public function __construct(TempleNewsService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
