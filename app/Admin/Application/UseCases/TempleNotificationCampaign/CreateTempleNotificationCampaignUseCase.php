<?php

namespace App\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Admin\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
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
