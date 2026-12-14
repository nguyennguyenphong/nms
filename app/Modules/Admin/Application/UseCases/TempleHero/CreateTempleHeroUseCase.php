<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;

class CreateTempleHeroUseCase extends BaseUseCase
{
    public function __construct(protected TempleHeroService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleHeroEntity
    {
        $authId = $this->resolveAuthId();

        $entity = TempleHeroEntity::create(
            menuId: isset($data['menu_id']) ? (int) $data['menu_id'] : null,
            displayType: isset($data['display_type']) ? (int) $data['display_type'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            backgroundImage: isset($data['background_image']) ? (string) $data['background_image'] : null,
            backgroundColor: isset($data['background_color']) ? (string) $data['background_color'] : null,
            textColor: isset($data['text_color']) ? (string) $data['text_color'] : null,
            sourceType: isset($data['source_type']) ? (string) $data['source_type'] : null,
            sourceLimit: isset($data['source_limit']) ? (int) $data['source_limit'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
