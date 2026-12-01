<?php

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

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
