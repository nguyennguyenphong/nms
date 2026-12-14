<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Like;

class GetAllLikeUseCase extends BaseUseCase
{
    public function __construct(protected LikeService $service) {}

    /**
     * @return array<int, Like>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
