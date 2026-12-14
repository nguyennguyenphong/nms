<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleAbbotUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleAbbotDTO::forUpdate(
            data: $data,
            id: $id,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
