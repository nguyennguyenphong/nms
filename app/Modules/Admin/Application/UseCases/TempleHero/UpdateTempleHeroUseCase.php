<?php

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use Illuminate\Support\Facades\Auth;

class UpdateTempleHeroUseCase
{
    protected TempleHeroService $service;

    public function __construct(TempleHeroService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): TempleHeroEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = TempleHeroEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            menu_id: isset($data['menu_id']) ? $data['menu_id'] : $existing->getMenuId(),
            display_type: isset($data['display_type']) ? $data['display_type'] : $existing->getDisplayType(),
            title: isset($data['title']) ? $data['title'] : $existing->getTitle(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            background_image: isset($data['background_image']) ? $data['background_image'] : $existing->getBackgroundImage(),
            background_color: isset($data['background_color']) ? $data['background_color'] : $existing->getBackgroundColor(),
            text_color: isset($data['text_color']) ? $data['text_color'] : $existing->getTextColor(),
            source_type: isset($data['source_type']) ? $data['source_type'] : $existing->getSourceType(),
            source_limit: isset($data['source_limit']) ? $data['source_limit'] : $existing->getSourceLimit(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
