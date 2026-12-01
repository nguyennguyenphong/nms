<?php

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

class UpdateBookmarkUseCase
{
    protected BookmarkService $service;

    public function __construct(BookmarkService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): BookmarkEntity
    {
        $existing = $this->service->findById($id);
        $entity = BookmarkEntity::update(
            id: $existing->getId(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            bookmarkable_type: isset($data['bookmarkable_type']) ? $data['bookmarkable_type'] : $existing->getBookmarkableType(),
            bookmarkable_id: isset($data['bookmarkable_id']) ? $data['bookmarkable_id'] : $existing->getBookmarkableId()
        );

        return $this->service->update($entity);
    }
}
