<?php

namespace App\Admin\Application\UseCases\EventRegistration;

use App\Admin\Domain\Entities\EventRegistration;
use App\Admin\Services\EventRegistration\EventRegistrationService;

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
