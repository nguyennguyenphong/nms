<?php

namespace App\Admin\Application\UseCases\CharityActivity;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Admin\Services\CharityActivity\CharityActivityService;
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
