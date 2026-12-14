<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;

class UpdateTempleHeroUseCase extends BaseUseCase
{
    public function __construct(protected TempleHeroService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TempleHeroEntity
    {
        $existing = $this->service->findById($id);
        $entity = TempleHeroEntity::update(
            id: $existing->getId(),
            menuId: isset($data['menu_id']) ? (int) $data['menu_id'] : $existing->getMenuId(),
            displayType: isset($data['display_type']) ? (int) $data['display_type'] : $existing->getDisplayType(),
            title: isset($data['title']) ? (string) $data['title'] : $existing->getTitle(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            backgroundImage: isset($data['background_image']) ? (string) $data['background_image'] : $existing->getBackgroundImage(),
            backgroundColor: isset($data['background_color']) ? (string) $data['background_color'] : $existing->getBackgroundColor(),
            textColor: isset($data['text_color']) ? (string) $data['text_color'] : $existing->getTextColor(),
            sourceType: isset($data['source_type']) ? (string) $data['source_type'] : $existing->getSourceType(),
            sourceLimit: isset($data['source_limit']) ? (int) $data['source_limit'] : $existing->getSourceLimit(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
