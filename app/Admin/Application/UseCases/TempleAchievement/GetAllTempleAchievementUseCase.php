<?php

namespace App\Admin\Application\UseCases\TempleAchievement;

use App\Admin\Domain\Entities\TempleAchievement;
use App\Admin\Services\TempleAchievement\TempleAchievementService;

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
