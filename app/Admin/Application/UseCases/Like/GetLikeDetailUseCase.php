<?php

namespace App\Admin\Application\UseCases\Like;

use App\Admin\Domain\Entities\Like as LikeEntity;
use App\Admin\Services\Like\LikeService;

class GetLikeDetailUseCase
{
    protected LikeService $service;

    public function __construct(LikeService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): LikeEntity
    {
        return $this->service->findById($id);
    }
}
