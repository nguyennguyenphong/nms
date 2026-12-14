<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;

/**
 * @extends BaseRepositoryInterface<ContentSettingEntity>
 */
interface ContentSettingRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, ContentSettingEntity>
     */
    public function getAll(): array;

    public function create(ContentSettingEntity $entity): ContentSettingEntity;

    public function findById(int $id): ContentSettingEntity;

    public function update(ContentSettingEntity $entity): ContentSettingEntity;

    public function findByPolymorphic(string $contentType, string $contentCode): ?ContentSettingEntity;
}
