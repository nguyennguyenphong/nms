<?php

namespace App\Admin\Application\UseCases\CharityActivity;

use App\Admin\Services\CharityActivity\CharityActivityService;

class DeleteCharityActivityUseCase
{
    protected CharityActivityService $service;

    public function __construct(CharityActivityService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
