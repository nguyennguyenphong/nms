<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Bookmark;

class GetAllBookmarkUseCase extends BaseUseCase
{
    public function __construct(protected BookmarkService $service) {}

    /**
     * @return array<int, Bookmark>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
