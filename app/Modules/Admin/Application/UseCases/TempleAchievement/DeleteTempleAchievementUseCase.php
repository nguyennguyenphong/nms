<?php

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;

class DeleteTempleAchievementUseCase
{
    protected TempleAchievementService $service;

    public function __construct(TempleAchievementService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
