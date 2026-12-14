<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleNewsUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNewsService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    /**
     * @return array<int, TempleNewsEntity>
     */
    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
