<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;

/**
 * @extends BaseRepositoryInterface<TempleNotificationCampaignEntity>
 */
interface TempleNotificationCampaignRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, TempleNotificationCampaignEntity>
     */
    public function getAll(): array;

    public function create(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity;

    public function findById(int $id): TempleNotificationCampaignEntity;

    public function update(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity;

    public function getTotalCampaigns(): int;

    public function getTotalDraftData(): int;

    /**
     * @return array{total: int, draft: int, scheduled: int, completed: int, deleted: int}
     */
    public function getStats(): array;
}
