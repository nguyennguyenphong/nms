<?php

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;

class DeletePersonalAccessTokenUseCase
{
    protected PersonalAccessTokenService $service;

    public function __construct(PersonalAccessTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
