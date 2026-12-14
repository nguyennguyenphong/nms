<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHero;

class GetAllTempleHeroUseCase extends BaseUseCase
{
    public function __construct(protected TempleHeroService $service) {}

    /** @return array<int, TempleHero> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
