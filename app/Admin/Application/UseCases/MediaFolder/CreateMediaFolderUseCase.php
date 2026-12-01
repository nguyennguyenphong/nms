<?php

namespace App\Admin\Application\UseCases\MediaFolder;

use App\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use App\Admin\Services\MediaFolder\MediaFolderService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateMediaFolderUseCase
{
    protected MediaFolderService $service;

    public function __construct(MediaFolderService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): MediaFolderEntity
    {
        $entity = MediaFolderEntity::create(
            code: (string) Str::uuid7(),
            parent_id: isset($data['parent_id']) ? $data['parent_id'] : null,
            name: isset($data['name']) ? $data['name'] : null,
            slug: isset($data['slug']) ? $data['slug'] : null,
            path: isset($data['path']) ? $data['path'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
