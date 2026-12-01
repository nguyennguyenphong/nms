<?php

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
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
