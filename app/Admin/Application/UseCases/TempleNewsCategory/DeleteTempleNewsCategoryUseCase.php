<?php

namespace App\Admin\Application\UseCases\TempleNewsCategory;

use App\Admin\Services\TempleNewsCategory\TempleNewsCategoryService;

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
