<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;

class CreateTempleEventUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleEventService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleEventEntity
    {
        $dto = TempleEventDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId()
        );

        return $this->service->create($dto);
    }
}
