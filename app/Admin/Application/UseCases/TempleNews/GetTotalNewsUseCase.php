<?php

namespace App\Admin\Application\UseCases\TempleNews;

use App\Admin\Services\TempleNews\TempleNewsService;

class GetTotalNewsUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getTotalNews();
    }
}
