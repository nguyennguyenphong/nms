<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleNotificationCampaignUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationCampaignService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
