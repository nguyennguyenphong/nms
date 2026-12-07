<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;

class DeleteTempleEventCategoryUseCase
{
    public function __construct(
        private readonly TempleEventCategoryService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
