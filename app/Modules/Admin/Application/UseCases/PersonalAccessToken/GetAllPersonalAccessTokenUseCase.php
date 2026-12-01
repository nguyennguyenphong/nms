<?php

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken;

class GetAllPersonalAccessTokenUseCase
{
    protected PersonalAccessTokenService $service;

    public function __construct(PersonalAccessTokenService $service)
    {
        $this->service = $service;
    }

    /** @return PersonalAccessToken[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
