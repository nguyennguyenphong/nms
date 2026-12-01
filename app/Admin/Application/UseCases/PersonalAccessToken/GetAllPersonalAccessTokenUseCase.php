<?php

namespace App\Admin\Application\UseCases\PersonalAccessToken;

use App\Admin\Domain\Entities\PersonalAccessToken;
use App\Admin\Services\PersonalAccessToken\PersonalAccessTokenService;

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
