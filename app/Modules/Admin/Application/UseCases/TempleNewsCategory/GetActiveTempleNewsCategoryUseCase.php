<?php

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;

class GetActiveTempleNewsCategoryUseCase
{
    public function __construct(private readonly TempleNewsCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getActiveTempleNewsCategory();
    }
}
