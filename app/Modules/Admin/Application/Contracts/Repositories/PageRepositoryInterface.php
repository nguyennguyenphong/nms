<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Page as PageEntity;

interface PageRepositoryInterface
{
    /** @return PageEntity[] */
    public function getAll(): array;

    public function create(PageEntity $entity): PageEntity;

    public function findByCode(string $code): PageEntity;

    public function update(PageEntity $entity): PageEntity;

    public function delete(string $code): bool;
}
