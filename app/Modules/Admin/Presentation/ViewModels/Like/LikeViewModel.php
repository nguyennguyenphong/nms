<?php

namespace App\Modules\Admin\Presentation\ViewModels\Like;

class LikeViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $likeable_type,
        public readonly ?int $likeable_id,
        public readonly ?int $user_id,
        public readonly ?string $reaction_type,
        public readonly ?string $created_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            likeable_type: $entity->getLikeableType(),
            likeable_id: $entity->getLikeableId(),
            user_id: $entity->getUserId(),
            reaction_type: $entity->getReactionType(),
            created_at: $entity->getCreatedAt()?->toDateTimeString()
        );
    }
}
