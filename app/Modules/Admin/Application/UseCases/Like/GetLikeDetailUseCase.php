<?php

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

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
