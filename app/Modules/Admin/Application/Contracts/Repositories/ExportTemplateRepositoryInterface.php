<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ExportTemplateRepositoryInterface
{
    public function getAll(): array;

    public function create(ExportTemplateEntity $entity): ExportTemplateEntity;

    public function findById(int $id): ExportTemplateEntity;

    public function update(ExportTemplateEntity $entity): ExportTemplateEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalTemplates(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;
}
