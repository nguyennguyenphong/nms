<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MediaFolderRepositoryInterface
{
    /** @return MediaFolderEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findBySlug(string $slug): ?MediaFolderEntity;

    public function create(MediaFolderEntity $entity): MediaFolderEntity;

    public function findByCode(string $code): MediaFolderEntity;

    public function update(MediaFolderEntity $entity): MediaFolderEntity;

    public function delete(string $code): bool;
}
