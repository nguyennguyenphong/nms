<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;

class CreatePageUseCase extends BaseUseCase
{
    public function __construct(
        protected PageService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PageEntity
    {
        $authId = $this->resolveAuthId();

        $entity = PageEntity::create(
            title: isset($data['title']) ? (string) $data['title'] : null,
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            metaTitle: isset($data['meta_title']) ? (string) $data['meta_title'] : null,
            metaDescription: isset($data['meta_description']) ? (string) $data['meta_description'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            isSystem: isset($data['is_system']) ? (bool) $data['is_system'] : null,
            version: isset($data['version']) ? (string) $data['version'] : 'LK 0.0.0',
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
