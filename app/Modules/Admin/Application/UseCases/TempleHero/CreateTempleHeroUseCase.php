<?php

namespace App\Modules\Admin\Application\UseCases\TempleHero;

use App\Modules\Admin\Application\Services\TempleHero\TempleHeroService;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateTempleHeroUseCase
{
    protected TempleHeroService $service;

    public function __construct(TempleHeroService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleHeroEntity
    {
        $entity = TempleHeroEntity::create(
            code: (string) Str::uuid7(),
            menu_id: isset($data['menu_id']) ? $data['menu_id'] : null,
            display_type: isset($data['display_type']) ? $data['display_type'] : null,
            title: isset($data['title']) ? $data['title'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            background_image: isset($data['background_image']) ? $data['background_image'] : null,
            background_color: isset($data['background_color']) ? $data['background_color'] : null,
            text_color: isset($data['text_color']) ? $data['text_color'] : null,
            source_type: isset($data['source_type']) ? $data['source_type'] : null,
            source_limit: isset($data['source_limit']) ? $data['source_limit'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
