<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCampaign;

use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Class GetAllTempleNotificationCampaignUseCase
 *
 * Handles fetching paginated or unpaginated campaign records.
 */
class GetAllTempleNotificationCampaignUseCase
{
    /**
     * GetAllTempleNotificationCampaignUseCase constructor.
     *
     * @param  TempleNotificationCampaignService  $service
     */
    protected TempleNotificationCampaignService $service;

    public function __construct(TempleNotificationCampaignService $service)
    {
        $this->service = $service;
    }

    /**
     * Execute fetching paginated campaign records based on filter criteria.
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    /**
     * Execute fetching all campaign domain entities.
     *
     * @return TempleNotificationCampaign[]
     */
    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
