<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleEventUseCase extends BaseUseCase
{
    public function __construct(protected TempleEventService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleEventDTO::forUpdate($data, $id, $this->resolveAuthId());

        return $this->service->update($dto);
    }
}
