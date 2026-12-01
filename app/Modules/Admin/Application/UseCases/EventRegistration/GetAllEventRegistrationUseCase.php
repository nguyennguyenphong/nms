<?php

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Domain\Entities\EventRegistration;

class GetAllEventRegistrationUseCase
{
    protected EventRegistrationService $service;

    public function __construct(EventRegistrationService $service)
    {
        $this->service = $service;
    }

    /** @return EventRegistration[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
