<?php

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use Illuminate\Support\Facades\Auth;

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
            title: $data['title'],
            slug: isset($data['slug']) ? $data['slug'] : null,
            link: isset($data['link']) ? $data['link'] : null,
            icon: isset($data['icon']) ? $data['icon'] : null,
            target: $data['target'] ?? '_self',
            parent_id: isset($data['parent_id']) ? $data['parent_id'] : null,
            display_order: isset($data['display_order']) ? (int) $data['display_order'] : 0,
            depth: isset($data['depth']) ? (int) $data['depth'] : 0,
            guard_name: $data['guard_name'] ?? 'web',
            visibility: $data['visibility'] ?? 'all',
            type: $data['type'] ?? 'custom',
            reference_id: isset($data['reference_id']) ? $data['reference_id'] : null,
            is_active: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            is_system: isset($data['is_system']) ? (bool) $data['is_system'] : false,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
