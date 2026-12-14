<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\DTOs\Monastic\MonasticDTO;
use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Monastic;

class CreateMonasticUseCase extends BaseUseCase
{
    public function __construct(
        private readonly MonasticService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Monastic
    {
        $dto = MonasticDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId()
        );

        return $this->service->create($dto);
    }
}
