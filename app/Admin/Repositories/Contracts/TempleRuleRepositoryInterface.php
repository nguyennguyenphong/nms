<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\TempleRule;
use App\Admin\Domain\Entities\TempleRule as TempleRuleEntity;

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
