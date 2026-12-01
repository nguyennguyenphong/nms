<?php

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use Illuminate\Support\Facades\Auth;

/**
 * UseCase to handle updating an existing CharityActivity with optimistic locking.
 */
class UpdateCharityActivityUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    /**
     * Execute the update use case.
     */
    public function execute(string $code, array $data): UpdateResult
    {
        $dto = CharityActivityDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
