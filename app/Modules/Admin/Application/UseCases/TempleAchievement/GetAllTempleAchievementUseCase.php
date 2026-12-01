<?php

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Domain\Entities\TempleAchievement;

class GetAllTempleAchievementUseCase
{
    protected TempleAchievementService $service;

    public function __construct(TempleAchievementService $service)
    {
        $this->service = $service;
    }

    /** @return TempleAchievement[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
