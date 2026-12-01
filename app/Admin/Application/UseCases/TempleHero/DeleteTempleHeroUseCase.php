<?php

namespace App\Admin\Application\UseCases\TempleHero;

use App\Admin\Services\TempleHero\TempleHeroService;

class DeleteTempleHeroUseCase
{
    protected TempleHeroService $service;

    public function __construct(TempleHeroService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
