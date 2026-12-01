<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleRule;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;

interface TempleRuleRepositoryInterface
{
    /** @return TempleRuleEntity[] */
    public function getAll(): array;

    public function create(TempleRuleEntity $entity): TempleRuleEntity;

    public function findByCode(string $code): TempleRuleEntity;

    public function update(TempleRuleEntity $entity): TempleRuleEntity;

    public function delete(string $code): bool;

    public function get(): ?TempleRule;

    public function hasRecord(): bool;
}
