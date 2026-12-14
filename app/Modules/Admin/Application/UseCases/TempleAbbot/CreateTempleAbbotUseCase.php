<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleAbbot;

class CreateTempleAbbotUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleAbbot
    {
        $dto = TempleAbbotDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->create($dto);
    }
}
