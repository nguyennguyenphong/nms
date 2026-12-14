<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;

/**
 * @extends BaseRepositoryInterface<TaggableEntity>
 */
interface TaggableRepositoryInterface extends BaseRepositoryInterface
{
    public function create(TaggableEntity $entity): TaggableEntity;

    public function findById(int $id): TaggableEntity;

    public function update(TaggableEntity $entity): TaggableEntity;
}
