<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;

/**
 * @extends BaseRepositoryInterface<ExportTemplateEntity>
 */
interface ExportTemplateRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, ExportTemplateEntity>
     */
    public function getAll(): array;

    public function create(ExportTemplateEntity $entity): ExportTemplateEntity;

    public function findById(int $id): ExportTemplateEntity;

    public function update(ExportTemplateEntity $entity): ExportTemplateEntity;

    public function getTotalTemplates(): int;

    public function getTotalHiddenData(): int;
}
