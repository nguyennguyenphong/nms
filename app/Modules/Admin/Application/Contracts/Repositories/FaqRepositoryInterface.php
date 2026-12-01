<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

interface FaqRepositoryInterface
{
    /** @return FaqEntity[] */
    public function getAll(): array;

    public function create(FaqEntity $entity): FaqEntity;

    public function findById(int $id): FaqEntity;

    public function update(FaqEntity $entity): FaqEntity;

    public function delete(int $id): bool;
}
