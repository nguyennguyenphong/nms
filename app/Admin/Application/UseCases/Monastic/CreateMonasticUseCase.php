<?php

namespace App\Admin\Application\UseCases\Monastic;

use App\Admin\Application\DTOs\Monastic\MonasticDTO;
use App\Admin\Domain\Entities\Monastic;
use App\Admin\Services\Monastic\MonasticService;
use Illuminate\Support\Facades\Auth;

class CreateMonasticUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(array $data): Monastic
    {
        $dto = MonasticDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($dto);
    }
}
