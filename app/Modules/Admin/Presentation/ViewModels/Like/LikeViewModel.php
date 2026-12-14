<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Like;

use App\Modules\Admin\Domain\Entities\Like as LikeEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class LikeViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $likeableType,
        public readonly int $likeableId,
        public readonly int $userId,
        public readonly string $reactionType,
        public readonly string $createdAt,
    ) {}

    public static function fromEntity(LikeEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            likeableType: $entity->getLikeableType(),
            likeableId: $entity->getLikeableId(),
            userId: $entity->getUserId(),
            reactionType: $entity->getReactionType(),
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
            'likeable_type' => $this->likeableType,
            'likeable_id' => $this->likeableId,
            'user_id' => $this->userId,
            'reaction_type' => $this->reactionType,
            'created_at' => $this->createdAt,
        ];
    }
}
