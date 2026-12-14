<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Buddhist;

class GetBuddhistDetailUseCase extends BaseUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(int $id): Buddhist
    {
        return $this->service->findById($id);
    }
}
