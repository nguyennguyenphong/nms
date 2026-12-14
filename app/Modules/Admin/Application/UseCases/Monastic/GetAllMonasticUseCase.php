<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Monastic;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllMonasticUseCase extends BaseUseCase
{
    public function __construct(
        private readonly MonasticService $service
    ) {}

    /**
     * @param  array<string, mixed>|null  $filters
     * @return array<int, Monastic>|LengthAwarePaginator
     */
    public function execute(?array $filters = null)
    {
        if ($filters === null) {
            return $this->service->getAll();
        }

        return $this->service->getPaginated($filters);
    }
}
