<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;

class GetTempleHeroDetailUseCase extends BaseUseCase
{
    public function __construct(protected TempleHeroService $service) {}

    public function execute(int $id): TempleHeroEntity
    {
        return $this->service->findById($id);
    }
}
