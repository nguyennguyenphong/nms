<?php

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleNewsCategoryUseCase
{
    public function __construct(
        protected TempleNewsCategoryService $service
    ) {}

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getAll(bool $onlyActive = false): array
    {
        return $this->service->getAll($onlyActive);
    }
}
