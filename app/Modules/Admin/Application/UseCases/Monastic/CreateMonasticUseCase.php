<?php

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\DTOs\Monastic\MonasticDTO;
use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Domain\Entities\Monastic;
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
