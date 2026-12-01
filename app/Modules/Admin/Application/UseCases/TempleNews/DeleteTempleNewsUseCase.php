<?php

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;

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
