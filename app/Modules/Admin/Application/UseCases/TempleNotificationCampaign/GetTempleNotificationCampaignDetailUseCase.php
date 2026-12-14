<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;

class GetTempleNotificationCampaignDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationCampaignService $service,
    ) {}

    public function execute(int $id): TempleNotificationCampaignEntity
    {
        return $this->service->findById($id);
    }
}
