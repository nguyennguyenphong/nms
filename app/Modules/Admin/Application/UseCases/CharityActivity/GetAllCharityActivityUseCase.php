<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllCharityActivityUseCase extends BaseUseCase
{
    public function __construct(protected CharityActivityService $service) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getService(): CharityActivityService
    {
        return $this->service;
    }
}
