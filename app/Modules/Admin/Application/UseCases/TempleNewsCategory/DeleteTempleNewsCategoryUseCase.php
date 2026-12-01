<?php

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;

class DeleteTempleNewsCategoryUseCase
{
    public function __construct(
        protected TempleNewsCategoryService $service
    ) {}

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
