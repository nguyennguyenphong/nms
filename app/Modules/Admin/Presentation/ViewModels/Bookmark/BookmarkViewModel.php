<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Bookmark;

use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class BookmarkViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly string $bookmarkableType,
        public readonly int $bookmarkableId,
        public readonly string $createdAt,
    ) {}

    public static function fromEntity(BookmarkEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            userId: $entity->getUserId(),
            bookmarkableType: $entity->getBookmarkableType(),
            bookmarkableId: $entity->getBookmarkableId(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'bookmarkable_type' => $this->bookmarkableType,
            'bookmarkable_id' => $this->bookmarkableId,
            'created_at' => $this->createdAt,
        ];
    }
}
