<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleNotificationCampaignRepositoryInterface
{
    /** @return TempleNotificationCampaignEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity;

    public function findByCode(string $code): TempleNotificationCampaignEntity;

    public function update(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity;

    public function delete(string $code): bool;

    public function getTotalCampaigns(): int;

    public function getTotalDeletedData(): int;

    public function getTotalDraftData(): int;
}
