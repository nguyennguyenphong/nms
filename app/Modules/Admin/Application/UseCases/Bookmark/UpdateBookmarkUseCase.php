<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Bookmark;

use App\Modules\Admin\Application\Services\Bookmark\BookmarkService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

class UpdateBookmarkUseCase extends BaseUseCase
{
    public function __construct(protected BookmarkService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): BookmarkEntity
    {
        $existing = $this->service->findById($id);
        $entity = BookmarkEntity::update(
            id: $existing->getId(),
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            bookmarkableType: isset($data['bookmarkable_type']) ? (string) $data['bookmarkable_type'] : $existing->getBookmarkableType(),
            bookmarkableId: isset($data['bookmarkable_id']) ? (int) $data['bookmarkable_id'] : $existing->getBookmarkableId()
        );

        return $this->service->update($entity);
    }
}
