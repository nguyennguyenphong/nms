<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleNotificationCampaignUseCase
{
    public function __construct(
        protected readonly TempleNotificationCampaignService $service
    ) {}

    public function execute(array $data): TempleNotificationCampaignEntity
    {
        $dto = TempleNotificationCampaignDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
