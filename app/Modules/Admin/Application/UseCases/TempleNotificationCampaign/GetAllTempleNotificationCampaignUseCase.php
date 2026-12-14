<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class GetAllTempleNotificationCampaignUseCase
 *
 * Handles fetching paginated or unpaginated campaign records.
 */
class GetAllTempleNotificationCampaignUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationCampaignService $service,
    ) {}

    /**
     * Execute fetching paginated campaign records based on filter criteria.
     *
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    /**
     * Execute fetching all campaign domain entities.
     *
     * @return array<int, TempleNotificationCampaign>
     */
    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
