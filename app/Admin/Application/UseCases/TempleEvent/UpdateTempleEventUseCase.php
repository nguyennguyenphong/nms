<?php

namespace App\Admin\Application\UseCases\TempleEvent;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Admin\Services\TempleEvent\TempleEventService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleEventUseCase
{
    protected TempleEventService $service;

    public function __construct(TempleEventService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleEventDTO::forUpdate($data, $code, Auth::id() ? (int) Auth::id() : null);

        return $this->service->update($dto);
    }
}
