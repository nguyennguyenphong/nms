<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

interface FaqRepositoryInterface
{
    /** @return FaqEntity[] */
    public function getAll(): array;

    public function create(FaqEntity $entity): FaqEntity;

    public function findByCode(string $code): FaqEntity;

    public function update(FaqEntity $entity): FaqEntity;

    public function delete(string $code): bool;
}
