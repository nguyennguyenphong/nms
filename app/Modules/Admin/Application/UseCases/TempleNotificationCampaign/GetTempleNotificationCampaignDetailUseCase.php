<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;

class GetTempleNotificationCampaignDetailUseCase
{
    protected TempleNotificationCampaignService $service;

    public function __construct(TempleNotificationCampaignService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleNotificationCampaignEntity
    {
        return $this->service->findByCode($code);
    }
}
