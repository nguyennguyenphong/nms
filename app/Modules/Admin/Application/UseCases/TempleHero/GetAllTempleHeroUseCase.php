<?php

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Domain\Entities\TempleHero;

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
