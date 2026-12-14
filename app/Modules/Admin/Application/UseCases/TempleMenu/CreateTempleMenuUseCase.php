<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;

class CreateTempleMenuUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleMenuService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleMenuEntity
    {
        $authId = $this->resolveAuthId();

        $entity = TempleMenuEntity::create(
            title: $data['title'],
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            link: isset($data['link']) ? (string) $data['link'] : null,
            icon: isset($data['icon']) ? (string) $data['icon'] : null,
            target: (string) ($data['target'] ?? '_self'),
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : 0,
            depth: isset($data['depth']) ? (int) $data['depth'] : 0,
            guardName: (string) ($data['guard_name'] ?? 'web'),
            visibility: (string) ($data['visibility'] ?? 'all'),
            type: (string) ($data['type'] ?? 'custom'),
            referenceId: isset($data['reference_id']) ? (int) $data['reference_id'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            isSystem: isset($data['is_system']) ? (bool) $data['is_system'] : false,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
