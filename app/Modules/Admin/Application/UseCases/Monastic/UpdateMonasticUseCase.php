<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\DTOs\Monastic\MonasticDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateMonasticUseCase extends BaseUseCase
{
    public function __construct(
        private readonly MonasticService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = MonasticDTO::forUpdate(
            id: $id,
            data: $data,
            userId: $this->resolveAuthId()
        );

        return $this->service->update($dto);
    }
}
