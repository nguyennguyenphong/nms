<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleNotificationCampaignUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleNotificationCampaignService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleNotificationCampaignDTO::forUpdate(
            data: $data,
            id: $id,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
