<?php

namespace App\Admin\Application\UseCases\Monastic;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\Monastic\MonasticDTO;
use App\Admin\Services\Monastic\MonasticService;
use Illuminate\Support\Facades\Auth;

class UpdateMonasticUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = MonasticDTO::forUpdate(
            code: $code,
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($dto);
    }
}
