<?php

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;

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
