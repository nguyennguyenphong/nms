<?php

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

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
