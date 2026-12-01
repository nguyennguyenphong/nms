<?php

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;

class DeleteEventRegistrationUseCase
{
    protected EventRegistrationService $service;

    public function __construct(EventRegistrationService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
