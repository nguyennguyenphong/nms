<?php

namespace App\Admin\Application\UseCases\Bookmark;

use App\Admin\Domain\Entities\Bookmark as BookmarkEntity;
use App\Admin\Services\Bookmark\BookmarkService;

class GetBookmarkDetailUseCase
{
    protected BookmarkService $service;

    public function __construct(BookmarkService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): BookmarkEntity
    {
        return $this->service->findById($id);
    }
}
