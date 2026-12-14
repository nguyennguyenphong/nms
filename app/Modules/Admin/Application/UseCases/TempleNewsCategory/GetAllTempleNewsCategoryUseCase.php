<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleNewsCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNewsCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    /**
     * @return array<int, TempleNewsCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array
    {
        return $this->service->getAll($onlyActive);
    }
}
