<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteEventRegistrationUseCase extends BaseUseCase
{
    public function __construct(protected EventRegistrationService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
