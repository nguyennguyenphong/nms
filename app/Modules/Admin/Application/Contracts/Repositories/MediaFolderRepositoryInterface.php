<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;

/**
 * @extends BaseRepositoryInterface<MediaFolderEntity>
 */
interface MediaFolderRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface
{
    public function findBySlug(string $slug): ?MediaFolderEntity;

    public function create(MediaFolderEntity $entity): MediaFolderEntity;

    public function findById(int $id): MediaFolderEntity;

    public function update(MediaFolderEntity $entity): MediaFolderEntity;
}
