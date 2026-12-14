<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleNewsCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNewsCategoryService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
