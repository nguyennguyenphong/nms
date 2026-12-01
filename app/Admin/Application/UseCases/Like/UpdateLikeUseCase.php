<?php

namespace App\Admin\Application\UseCases\Like;

use App\Admin\Domain\Entities\Like as LikeEntity;
use App\Admin\Services\Like\LikeService;

class UpdateLikeUseCase
{
    protected LikeService $service;

    public function __construct(LikeService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): LikeEntity
    {
        $existing = $this->service->findById($id);
        $entity = LikeEntity::update(
            id: $existing->getId(),
            likeable_type: isset($data['likeable_type']) ? $data['likeable_type'] : $existing->getLikeableType(),
            likeable_id: isset($data['likeable_id']) ? $data['likeable_id'] : $existing->getLikeableId(),
            user_id: isset($data['user_id']) ? $data['user_id'] : $existing->getUserId(),
            reaction_type: isset($data['reaction_type']) ? $data['reaction_type'] : $existing->getReactionType()
        );

        return $this->service->update($entity);
    }
}
