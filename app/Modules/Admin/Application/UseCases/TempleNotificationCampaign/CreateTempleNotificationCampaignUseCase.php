<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;

class CreateTempleNotificationCampaignUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleNotificationCampaignService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleNotificationCampaignEntity
    {
        $dto = TempleNotificationCampaignDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->create($dto);
    }
}
