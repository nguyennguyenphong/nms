<?php

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateTempleMenuUseCase
{
    protected TempleMenuService $service;

    public function __construct(TempleMenuService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleMenuEntity
    {
        $entity = TempleMenuEntity::create(
            code: (string) Str::uuid7(),
            title: isset($data['title']) ? $data['title'] : null,
            slug: isset($data['slug']) ? $data['slug'] : null,
            link: isset($data['link']) ? $data['link'] : null,
            icon: isset($data['icon']) ? $data['icon'] : null,
            target: isset($data['target']) ? $data['target'] : null,
            parent_id: isset($data['parent_id']) ? $data['parent_id'] : null,
            display_order: isset($data['display_order']) ? $data['display_order'] : null,
            depth: isset($data['depth']) ? $data['depth'] : null,
            guard_name: isset($data['guard_name']) ? $data['guard_name'] : null,
            visibility: isset($data['visibility']) ? $data['visibility'] : null,
            type: isset($data['type']) ? $data['type'] : null,
            reference_id: isset($data['reference_id']) ? $data['reference_id'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            is_system: isset($data['is_system']) ? $data['is_system'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
