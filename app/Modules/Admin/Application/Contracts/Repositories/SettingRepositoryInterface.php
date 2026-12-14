<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;

/**
 * @extends BaseRepositoryInterface<SettingEntity>
 */
interface SettingRepositoryInterface extends BaseRepositoryInterface
{
    public function create(SettingEntity $entity): SettingEntity;

    public function findById(int $id): SettingEntity;

    public function update(SettingEntity $entity): SettingEntity;

    public function updateValueByKey(string $key, ?string $value): void;
}
