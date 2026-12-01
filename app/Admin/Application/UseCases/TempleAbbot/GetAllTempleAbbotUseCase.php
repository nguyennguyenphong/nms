<?php

namespace App\Admin\Application\UseCases\TempleAbbot;

use App\Admin\Services\TempleAbbot\TempleAbbotService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleAbbotUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
