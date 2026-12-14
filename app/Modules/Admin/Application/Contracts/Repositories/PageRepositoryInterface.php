<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Page as PageEntity;

/**
 * @extends BaseRepositoryInterface<PageEntity>
 */
interface PageRepositoryInterface extends BaseRepositoryInterface
{
    public function create(PageEntity $entity): PageEntity;

    public function findById(int $id): PageEntity;

    public function update(PageEntity $entity): PageEntity;
}
