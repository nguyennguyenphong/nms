<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

/**
 * @extends BaseRepositoryInterface<ContentRevisionEntity>
 */
interface ContentRevisionRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, ContentRevisionEntity>
     */
    public function getAll(): array;

    public function create(ContentRevisionEntity $entity): ContentRevisionEntity;

    public function findById(int $id): ContentRevisionEntity;

    public function update(ContentRevisionEntity $entity): ContentRevisionEntity;
}
