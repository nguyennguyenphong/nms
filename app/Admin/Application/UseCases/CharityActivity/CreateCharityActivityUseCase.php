<?php

namespace App\Admin\Application\UseCases\CharityActivity;

use App\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Admin\Services\CharityActivity\CharityActivityService;
use Illuminate\Support\Facades\Auth;

/**
 * UseCase to handle creation of a new CharityActivity.
 */
class CreateCharityActivityUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    /**
     * Execute the use case.
     */
    public function execute(array $data): CharityActivityEntity
    {
        $dto = CharityActivityDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
