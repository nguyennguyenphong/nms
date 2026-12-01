<?php

namespace App\Modules\Admin\Presentation\ViewModels\Bookmark;

class BookmarkViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $user_id,
        public readonly ?string $bookmarkable_type,
        public readonly ?int $bookmarkable_id,
        public readonly ?string $created_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            user_id: $entity->getUserId(),
            bookmarkable_type: $entity->getBookmarkableType(),
            bookmarkable_id: $entity->getBookmarkableId(),
            created_at: $entity->getCreatedAt()?->toDateTimeString()
        );
    }
}
