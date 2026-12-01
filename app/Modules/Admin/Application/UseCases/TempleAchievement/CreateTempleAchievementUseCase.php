<?php

namespace App\Modules\Admin\Application\UseCases\TempleAchievement;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementService;
use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateTempleAchievementUseCase
{
    protected TempleAchievementService $service;

    public function __construct(TempleAchievementService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleAchievementEntity
    {
        $entity = TempleAchievementEntity::create(
            code: (string) Str::uuid7(),
            achievement_name: isset($data['achievement_name']) ? $data['achievement_name'] : null,
            achievement_image: isset($data['achievement_image']) ? $data['achievement_image'] : null,
            achievement_icon: isset($data['achievement_icon']) ? $data['achievement_icon'] : null,
            achievement_icon_color: isset($data['achievement_icon_color']) ? $data['achievement_icon_color'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            display_order: isset($data['display_order']) ? $data['display_order'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
