<?php

namespace App\Admin\Application\UseCases\Like;

use App\Admin\Domain\Entities\Like;
use App\Admin\Services\Like\LikeService;

class GetAllLikeUseCase
{
    protected LikeService $service;

    public function __construct(LikeService $service)
    {
        $this->service = $service;
    }

    /** @return Like[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
