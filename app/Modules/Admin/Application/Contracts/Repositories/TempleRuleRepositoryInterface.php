<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;

/**
 * @extends BaseRepositoryInterface<TempleRuleEntity>
 */
interface TempleRuleRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, TempleRuleEntity>
     */
    public function getAll(): array;

    public function create(TempleRuleEntity $entity): TempleRuleEntity;

    public function findById(int $id): TempleRuleEntity;

    public function update(TempleRuleEntity $entity): TempleRuleEntity;

    public function get(): ?TempleRuleEntity;

    public function hasRecord(): bool;
}
