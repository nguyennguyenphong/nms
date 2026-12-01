<?php

namespace App\Admin\Application\UseCases\TempleAchievement;

use App\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;
use App\Admin\Services\TempleAchievement\TempleAchievementService;

class GetTempleAchievementDetailUseCase
{
    protected TempleAchievementService $service;

    public function __construct(TempleAchievementService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleAchievementEntity
    {
        return $this->service->findByCode($code);
    }
}
