<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Model as ModelEntity;

/**
 * @extends BaseRepositoryInterface<ModelEntity>
 */
interface ModelRepositoryInterface extends BaseRepositoryInterface
{
    public function create(ModelEntity $entity): ModelEntity;

    public function findById(int $id): ModelEntity;

    public function update(ModelEntity $entity): ModelEntity;
}
