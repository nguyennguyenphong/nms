<?php

namespace App\Admin\Application\UseCases\Bookmark;

use App\Admin\Services\Bookmark\BookmarkService;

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
