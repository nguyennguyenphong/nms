<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;

class CreateTempleAchievementUseCase extends BaseUseCase
{
    public function __construct(protected TempleAchievementService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleAchievementEntity
    {
        $authId = $this->resolveAuthId();

        $entity = TempleAchievementEntity::create(
            achievementName: isset($data['achievement_name']) ? (string) $data['achievement_name'] : null,
            achievementImage: isset($data['achievement_image']) ? (string) $data['achievement_image'] : null,
            achievementIcon: isset($data['achievement_icon']) ? (string) $data['achievement_icon'] : null,
            achievementIconColor: isset($data['achievement_icon_color']) ? (string) $data['achievement_icon_color'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
