<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleHeroUseCase extends BaseUseCase
{
    public function __construct(protected TempleHeroService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
