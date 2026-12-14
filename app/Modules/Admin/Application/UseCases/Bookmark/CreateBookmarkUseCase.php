<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

class CreateBookmarkUseCase extends BaseUseCase
{
    public function __construct(protected BookmarkService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): BookmarkEntity
    {
        $entity = BookmarkEntity::create(
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            bookmarkableType: isset($data['bookmarkable_type']) ? (string) $data['bookmarkable_type'] : null,
            bookmarkableId: isset($data['bookmarkable_id']) ? (int) $data['bookmarkable_id'] : null
        );

        return $this->service->create($entity);
    }
}
