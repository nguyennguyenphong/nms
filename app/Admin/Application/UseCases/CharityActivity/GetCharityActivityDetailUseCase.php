<?php

namespace App\Admin\Application\UseCases\CharityActivity;

use App\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Admin\Services\CharityActivity\CharityActivityService;

class GetCharityActivityDetailUseCase
{
    protected CharityActivityService $service;

    public function __construct(CharityActivityService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): CharityActivityEntity
    {
        return $this->service->findByCode($code);
    }
}
