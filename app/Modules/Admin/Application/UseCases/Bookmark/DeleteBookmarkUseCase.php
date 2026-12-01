<?php

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;

class DeleteBookmarkUseCase
{
    protected BookmarkService $service;

    public function __construct(BookmarkService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
