<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;

interface ContentSettingRepositoryInterface
{
    /** @return ContentSettingEntity[] */
    public function getAll(): array;

    public function create(ContentSettingEntity $entity): ContentSettingEntity;

    public function findById(int $id): ContentSettingEntity;

    public function update(ContentSettingEntity $entity): ContentSettingEntity;

    public function delete(int $id): bool;

    public function findByPolymorphic(string $contentType, string $contentCode): ?ContentSettingEntity;
}
