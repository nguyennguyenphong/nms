<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\DTOs\Buddhist\BuddhistDTO;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Buddhist;

class CreateBuddhistUseCase extends BaseUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Buddhist
    {
        $dto = BuddhistDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId()
        );

        return $this->service->create($dto);
    }
}
