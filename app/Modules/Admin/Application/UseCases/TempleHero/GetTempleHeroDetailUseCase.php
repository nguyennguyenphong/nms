<?php

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;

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
