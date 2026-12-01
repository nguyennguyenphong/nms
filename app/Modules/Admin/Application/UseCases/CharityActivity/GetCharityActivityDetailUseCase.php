<?php

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;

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
