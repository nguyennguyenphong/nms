<?php

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;
use Illuminate\Support\Facades\Auth;

class UpdateTempleAchievementUseCase
{
    protected TempleAchievementService $service;

    public function __construct(TempleAchievementService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): TempleAchievementEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = TempleAchievementEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            achievement_name: isset($data['achievement_name']) ? $data['achievement_name'] : $existing->getAchievementName(),
            achievement_image: isset($data['achievement_image']) ? $data['achievement_image'] : $existing->getAchievementImage(),
            achievement_icon: isset($data['achievement_icon']) ? $data['achievement_icon'] : $existing->getAchievementIcon(),
            achievement_icon_color: isset($data['achievement_icon_color']) ? $data['achievement_icon_color'] : $existing->getAchievementIconColor(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            display_order: isset($data['display_order']) ? $data['display_order'] : $existing->getDisplayOrder(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
