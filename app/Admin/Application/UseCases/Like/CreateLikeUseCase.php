<?php

namespace App\Admin\Application\UseCases\Like;

use App\Admin\Domain\Entities\Like as LikeEntity;
use App\Admin\Services\Like\LikeService;

class CreateLikeUseCase
{
    protected LikeService $service;

    public function __construct(LikeService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): LikeEntity
    {
        $entity = LikeEntity::create(
            likeable_type: isset($data['likeable_type']) ? $data['likeable_type'] : null,
            likeable_id: isset($data['likeable_id']) ? $data['likeable_id'] : null,
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            reaction_type: isset($data['reaction_type']) ? $data['reaction_type'] : null
        );

        return $this->service->create($entity);
    }
}
