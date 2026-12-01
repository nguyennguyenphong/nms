<?php

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use Illuminate\Support\Facades\Auth;

class UpdateTempleMenuUseCase
{
    protected TempleMenuService $service;

    public function __construct(TempleMenuService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): TempleMenuEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = TempleMenuEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            title: isset($data['title']) ? $data['title'] : $existing->getTitle(),
            slug: isset($data['slug']) ? $data['slug'] : $existing->getSlug(),
            link: isset($data['link']) ? $data['link'] : $existing->getLink(),
            icon: isset($data['icon']) ? $data['icon'] : $existing->getIcon(),
            target: isset($data['target']) ? $data['target'] : $existing->getTarget(),
            parent_id: isset($data['parent_id']) ? $data['parent_id'] : $existing->getParentId(),
            display_order: isset($data['display_order']) ? $data['display_order'] : $existing->getDisplayOrder(),
            depth: isset($data['depth']) ? $data['depth'] : $existing->getDepth(),
            guard_name: isset($data['guard_name']) ? $data['guard_name'] : $existing->getGuardName(),
            visibility: isset($data['visibility']) ? $data['visibility'] : $existing->getVisibility(),
            type: isset($data['type']) ? $data['type'] : $existing->getType(),
            reference_id: isset($data['reference_id']) ? $data['reference_id'] : $existing->getReferenceId(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            is_system: isset($data['is_system']) ? $data['is_system'] : $existing->getIsSystem(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
