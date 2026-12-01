<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;

class DeleteTempleNotificationCampaignUseCase
{
    protected TempleNotificationCampaignService $service;

    public function __construct(TempleNotificationCampaignService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
