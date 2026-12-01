<?php

namespace App\Admin\Application\UseCases\EventRegistration;

use App\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use App\Admin\Services\EventRegistration\EventRegistrationService;

class GetEventRegistrationDetailUseCase
{
    protected EventRegistrationService $service;

    public function __construct(EventRegistrationService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): EventRegistrationEntity
    {
        return $this->service->findByCode($code);
    }
}
