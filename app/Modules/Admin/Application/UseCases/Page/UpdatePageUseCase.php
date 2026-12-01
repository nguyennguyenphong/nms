<?php

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;
use Illuminate\Support\Facades\Auth;

class UpdatePageUseCase
{
    protected PageService $service;

    public function __construct(PageService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): PageEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = PageEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            title: isset($data['title']) ? $data['title'] : $existing->getTitle(),
            slug: isset($data['slug']) ? $data['slug'] : $existing->getSlug(),
            content: isset($data['content']) ? $data['content'] : $existing->getContent(),
            meta_title: isset($data['meta_title']) ? $data['meta_title'] : $existing->getMetaTitle(),
            meta_description: isset($data['meta_description']) ? $data['meta_description'] : $existing->getMetaDescription(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            is_system: isset($data['is_system']) ? $data['is_system'] : $existing->getIsSystem(),
            version: $existing->getVersion(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
