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

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
