<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;

interface SettingRepositoryInterface
{
    /** @return SettingEntity[] */
    public function getAll(): array;

    public function create(SettingEntity $entity): SettingEntity;

    public function findById(int $id): SettingEntity;

    public function update(SettingEntity $entity): SettingEntity;

    public function delete(int $id): bool;

    public function updateValueByKey(string $key, ?string $value): void;
}
