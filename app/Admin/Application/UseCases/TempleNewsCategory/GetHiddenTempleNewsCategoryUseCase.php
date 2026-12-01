<?php

namespace App\Admin\Application\UseCases\TempleNewsCategory;

use App\Admin\Services\TempleNewsCategory\TempleNewsCategoryService;

class GetHiddenTempleNewsCategoryUseCase
{
    public function __construct(private readonly TempleNewsCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getHiddenTempleNewsCategory();
    }
}
