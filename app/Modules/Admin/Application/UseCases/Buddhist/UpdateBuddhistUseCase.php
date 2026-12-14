<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\DTOs\Buddhist\BuddhistDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateBuddhistUseCase extends BaseUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = BuddhistDTO::forUpdate(
            id: $id,
            data: $data,
            userId: $this->resolveAuthId()
        );

        return $this->service->update($dto);
    }
}
