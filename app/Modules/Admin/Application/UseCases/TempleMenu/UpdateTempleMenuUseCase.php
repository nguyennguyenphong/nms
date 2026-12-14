<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;

class UpdateTempleMenuUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleMenuService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TempleMenuEntity
    {
        $existing = $this->service->findById($id);
        $entity = TempleMenuEntity::update(
            id: $existing->getId(),
            title: isset($data['title']) ? $data['title'] : $existing->getTitle(),
            slug: isset($data['slug']) ? (string) $data['slug'] : $existing->getSlug(),
            link: isset($data['link']) ? (string) $data['link'] : $existing->getLink(),
            icon: isset($data['icon']) ? (string) $data['icon'] : $existing->getIcon(),
            target: isset($data['target']) ? (string) $data['target'] : $existing->getTarget(),
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : $existing->getParentId(),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : $existing->getDisplayOrder(),
            depth: isset($data['depth']) ? (int) $data['depth'] : $existing->getDepth(),
            guardName: isset($data['guard_name']) ? (string) $data['guard_name'] : $existing->getGuardName(),
            visibility: isset($data['visibility']) ? (string) $data['visibility'] : $existing->getVisibility(),
            type: isset($data['type']) ? (string) $data['type'] : $existing->getType(),
            referenceId: isset($data['reference_id']) ? (int) $data['reference_id'] : $existing->getReferenceId(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            isSystem: isset($data['is_system']) ? (bool) $data['is_system'] : $existing->getIsSystem(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
