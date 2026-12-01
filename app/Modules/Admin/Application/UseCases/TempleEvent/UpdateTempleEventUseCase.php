<?php

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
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
