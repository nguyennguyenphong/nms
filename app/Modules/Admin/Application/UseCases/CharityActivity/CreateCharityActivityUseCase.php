<?php

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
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
