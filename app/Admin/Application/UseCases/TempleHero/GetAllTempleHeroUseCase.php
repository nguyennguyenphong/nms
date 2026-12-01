<?php

namespace App\Admin\Application\UseCases\TempleHero;

use App\Admin\Domain\Entities\TempleHero;
use App\Admin\Services\TempleHero\TempleHeroService;

class GetAllTempleHeroUseCase
{
    protected TempleHeroService $service;

    public function __construct(TempleHeroService $service)
    {
        $this->service = $service;
    }

    /** @return TempleHero[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
