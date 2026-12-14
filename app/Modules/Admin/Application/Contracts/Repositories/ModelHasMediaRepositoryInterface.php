<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;

/**
 * @extends BaseRepositoryInterface<ModelHasMediaEntity>
 */
interface ModelHasMediaRepositoryInterface extends BaseRepositoryInterface
{
    public function create(ModelHasMediaEntity $entity): ModelHasMediaEntity;

    public function findById(int $id): ModelHasMediaEntity;

    public function update(ModelHasMediaEntity $entity): ModelHasMediaEntity;
}
