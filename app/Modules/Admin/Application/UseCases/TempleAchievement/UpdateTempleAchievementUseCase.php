<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;

class UpdateTempleAchievementUseCase extends BaseUseCase
{
    public function __construct(protected TempleAchievementService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TempleAchievementEntity
    {
        $existing = $this->service->findById($id);
        $entity = TempleAchievementEntity::update(
            id: $existing->getId(),
            achievementName: isset($data['achievement_name']) ? (string) $data['achievement_name'] : $existing->getAchievementName(),
            achievementImage: isset($data['achievement_image']) ? (string) $data['achievement_image'] : $existing->getAchievementImage(),
            achievementIcon: isset($data['achievement_icon']) ? (string) $data['achievement_icon'] : $existing->getAchievementIcon(),
            achievementIconColor: isset($data['achievement_icon_color']) ? (string) $data['achievement_icon_color'] : $existing->getAchievementIconColor(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : $existing->getDisplayOrder(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
