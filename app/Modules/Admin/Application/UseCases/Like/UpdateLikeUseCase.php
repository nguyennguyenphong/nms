<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

class UpdateLikeUseCase extends BaseUseCase
{
    public function __construct(protected LikeService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): LikeEntity
    {
        $existing = $this->service->findById($id);
        $entity = LikeEntity::update(
            id: $existing->getId(),
            likeableType: isset($data['likeable_type']) ? (string) $data['likeable_type'] : $existing->getLikeableType(),
            likeableId: isset($data['likeable_id']) ? (int) $data['likeable_id'] : $existing->getLikeableId(),
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            reactionType: isset($data['reaction_type']) ? (string) $data['reaction_type'] : $existing->getReactionType()
        );

        return $this->service->update($entity);
    }
}
