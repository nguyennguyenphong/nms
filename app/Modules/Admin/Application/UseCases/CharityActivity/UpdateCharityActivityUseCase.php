<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

/**
 * UseCase to handle updating an existing CharityActivity with optimistic locking.
 */
class UpdateCharityActivityUseCase extends BaseUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    /**
     * Execute the update use case.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = CharityActivityDTO::forUpdate(
            data: $data,
            id: $id,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
