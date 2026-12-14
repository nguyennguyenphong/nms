<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;

class UpdatePageUseCase extends BaseUseCase
{
    public function __construct(
        protected PageService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PageEntity
    {
        $existing = $this->service->findById($id);
        $entity = PageEntity::update(
            id: $existing->getId(),
            title: isset($data['title']) ? (string) $data['title'] : $existing->getTitle(),
            slug: isset($data['slug']) ? (string) $data['slug'] : $existing->getSlug(),
            content: isset($data['content']) ? (string) $data['content'] : $existing->getContent(),
            metaTitle: isset($data['meta_title']) ? (string) $data['meta_title'] : $existing->getMetaTitle(),
            metaDescription: isset($data['meta_description']) ? (string) $data['meta_description'] : $existing->getMetaDescription(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            isSystem: isset($data['is_system']) ? (bool) $data['is_system'] : $existing->getIsSystem(),
            version: $existing->getVersion(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
