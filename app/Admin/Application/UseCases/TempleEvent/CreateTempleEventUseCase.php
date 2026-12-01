<?php

namespace App\Admin\Application\UseCases\TempleEvent;

use App\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Admin\Services\TempleEvent\TempleEventService;
use Illuminate\Support\Facades\Auth;

class CreateTempleEventUseCase
{
    public function __construct(
        protected readonly TempleEventService $service
    ) {}

    public function execute(array $data): TempleEventEntity
    {
        $dto = TempleEventDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($dto);
    }
}
