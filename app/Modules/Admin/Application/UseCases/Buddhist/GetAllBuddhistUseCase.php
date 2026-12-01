<?php

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllBuddhistUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
