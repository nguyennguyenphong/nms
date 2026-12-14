<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

class GetLikeDetailUseCase extends BaseUseCase
{
    public function __construct(protected LikeService $service) {}

    public function execute(int $id): LikeEntity
    {
        return $this->service->findById($id);
    }
}
