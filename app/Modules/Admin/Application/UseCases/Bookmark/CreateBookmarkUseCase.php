<?php

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

class CreateBookmarkUseCase
{
    protected BookmarkService $service;

    public function __construct(BookmarkService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): BookmarkEntity
    {
        $entity = BookmarkEntity::create(
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            bookmarkable_type: isset($data['bookmarkable_type']) ? $data['bookmarkable_type'] : null,
            bookmarkable_id: isset($data['bookmarkable_id']) ? $data['bookmarkable_id'] : null
        );

        return $this->service->create($entity);
    }
}
