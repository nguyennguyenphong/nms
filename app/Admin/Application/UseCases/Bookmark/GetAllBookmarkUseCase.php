<?php

namespace App\Admin\Application\UseCases\Bookmark;

use App\Admin\Domain\Entities\Bookmark;
use App\Admin\Services\Bookmark\BookmarkService;

class GetAllBookmarkUseCase
{
    protected BookmarkService $service;

    public function __construct(BookmarkService $service)
    {
        $this->service = $service;
    }

    /** @return Bookmark[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
