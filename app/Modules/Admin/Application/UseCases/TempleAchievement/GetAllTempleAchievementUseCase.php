<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleAchievement;

class GetAllTempleAchievementUseCase extends BaseUseCase
{
    public function __construct(protected TempleAchievementService $service) {}

    /** @return array<int, TempleAchievement> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
