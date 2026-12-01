<?php

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreatePageUseCase
{
    protected PageService $service;

    public function __construct(PageService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PageEntity
    {
        $entity = PageEntity::create(
            code: (string) Str::uuid7(),
            title: isset($data['title']) ? $data['title'] : null,
            slug: isset($data['slug']) ? $data['slug'] : null,
            content: isset($data['content']) ? $data['content'] : null,
            meta_title: isset($data['meta_title']) ? $data['meta_title'] : null,
            meta_description: isset($data['meta_description']) ? $data['meta_description'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            is_system: isset($data['is_system']) ? $data['is_system'] : null,
            version: isset($data['version']) ? $data['version'] : 'LK 0.0.0',
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
