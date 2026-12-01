<?php

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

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
