<?php

namespace App\Admin\Application\UseCases\PersonalAccessToken;

use App\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;
use App\Admin\Services\PersonalAccessToken\PersonalAccessTokenService;

class GetPersonalAccessTokenDetailUseCase
{
    protected PersonalAccessTokenService $service;

    public function __construct(PersonalAccessTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): PersonalAccessTokenEntity
    {
        return $this->service->findByCode($code);
    }
}
