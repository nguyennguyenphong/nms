<?php

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Domain\Entities\Like;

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
