<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleNotificationTemplateRepositoryInterface
{
    /** @return TempleNotificationTemplateEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalTemplates(): int;

    public function getTotalInactiveTemplates(): int;

    public function getTotalDeletedTemplates(): int;

    public function create(TempleNotificationTemplateEntity $entity): TempleNotificationTemplateEntity;

    public function findByCode(string $code): TempleNotificationTemplateEntity;

    public function update(TempleNotificationTemplateEntity $entity): TempleNotificationTemplateEntity;

    public function delete(string $code): bool;
}
