<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleMediaUseCase extends BaseUseCase
{
    public function __construct(protected TempleMediaService $service) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    /**
     * @return array<int, TempleMediaEntity>
     */
    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
