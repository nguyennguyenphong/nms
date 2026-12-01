<?php

namespace App\Admin\Application\UseCases\TempleHero;

use App\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use App\Admin\Services\TempleHero\TempleHeroService;

class GetTempleHeroDetailUseCase
{
    protected TempleHeroService $service;

    public function __construct(TempleHeroService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleHeroEntity
    {
        return $this->service->findByCode($code);
    }
}
