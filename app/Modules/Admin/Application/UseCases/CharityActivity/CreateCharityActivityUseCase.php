<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;

/**
 * UseCase to handle creation of a new CharityActivity.
 */
class CreateCharityActivityUseCase extends BaseUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    /**
     * Execute the use case.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): CharityActivityEntity
    {
        $dto = CharityActivityDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->create($dto);
    }
}
