<?php

namespace App\Modules\Admin\Application\Services\MediaFolder;

use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use App\Modules\Admin\Application\Contracts\Repositories\MediaFolderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class MediaFolderService
{
    protected MediaFolderRepositoryInterface $repository;

    public function __construct(MediaFolderRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return MediaFolderEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(MediaFolderEntity $entity): MediaFolderEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findBySlug(string $slug): ?MediaFolderEntity
    {
        return $this->repository->findBySlug($slug);
    }

    public function findByCode(string $code): MediaFolderEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(MediaFolderEntity $entity): MediaFolderEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }
}
