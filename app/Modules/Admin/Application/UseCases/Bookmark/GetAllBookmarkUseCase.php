<?php

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Domain\Entities\Bookmark;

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
