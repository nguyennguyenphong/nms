<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EventRegistration;

class GetAllEventRegistrationUseCase extends BaseUseCase
{
    public function __construct(protected EventRegistrationService $service) {}

    /**
     * @return array<int, EventRegistration>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
