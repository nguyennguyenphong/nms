<?php

namespace App\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Admin\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleNotificationCampaignUseCase
{
    public function __construct(
        protected readonly TempleNotificationCampaignService $service
    ) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleNotificationCampaignDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
