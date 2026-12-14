<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;

class GetEventRegistrationDetailUseCase extends BaseUseCase
{
    public function __construct(protected EventRegistrationService $service) {}

    public function execute(int $id): EventRegistrationEntity
    {
        return $this->service->findById($id);
    }
}
