<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

/**
 * @extends BaseRepositoryInterface<FaqEntity>
 */
interface FaqRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, FaqEntity>
     */
    public function getAll(): array;

    public function create(FaqEntity $entity): FaqEntity;

    public function findById(int $id): FaqEntity;

    public function update(FaqEntity $entity): FaqEntity;
}
