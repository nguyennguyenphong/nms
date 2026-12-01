<?php

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;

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
