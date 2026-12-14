<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

class GetBookmarkDetailUseCase extends BaseUseCase
{
    public function __construct(protected BookmarkService $service) {}

    public function execute(int $id): BookmarkEntity
    {
        return $this->service->findById($id);
    }
}
