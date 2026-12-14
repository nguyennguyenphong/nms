<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteLikeUseCase extends BaseUseCase
{
    public function __construct(protected LikeService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
