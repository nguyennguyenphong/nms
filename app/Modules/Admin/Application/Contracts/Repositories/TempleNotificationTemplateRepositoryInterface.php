<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;

/**
 * @extends BaseRepositoryInterface<TempleNotificationTemplateEntity>
 */
interface TempleNotificationTemplateRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface
{
    /**
     * @return array<int, TempleNotificationTemplateEntity>
     */
    public function getAll(): array;

    public function getTotalTemplates(): int;

    public function getTotalInactiveTemplates(): int;

    public function getTotalDeletedTemplates(): int;

    public function create(TempleNotificationTemplateEntity $entity): TempleNotificationTemplateEntity;

    public function findById(int $id): TempleNotificationTemplateEntity;

    public function update(TempleNotificationTemplateEntity $entity): TempleNotificationTemplateEntity;
}
