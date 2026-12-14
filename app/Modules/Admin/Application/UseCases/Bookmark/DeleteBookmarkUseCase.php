<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteBookmarkUseCase extends BaseUseCase
{
    public function __construct(protected BookmarkService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
