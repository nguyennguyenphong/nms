<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleNotificationCampaignRepositoryInterface
{
    /** @return TempleNotificationCampaignEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity;

    public function findById(int $id): TempleNotificationCampaignEntity;

    public function update(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity;

    public function delete(int $id): bool;

    public function getTotalCampaigns(): int;

    public function getTotalDeletedData(): int;

    public function getTotalDraftData(): int;

    /**
     * @return array{total: int, draft: int, scheduled: int, completed: int, deleted: int}
     */
    public function getStats(): array;
}
