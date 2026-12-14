<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleAchievementUseCase extends BaseUseCase
{
    public function __construct(protected TempleAchievementService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
