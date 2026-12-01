<?php

namespace App\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Admin\Services\TempleNotificationCampaign\TempleNotificationCampaignService;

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
