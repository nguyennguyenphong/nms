<?php

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;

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
