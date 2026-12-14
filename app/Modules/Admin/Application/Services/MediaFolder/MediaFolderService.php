<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\MediaFolder;

use App\Modules\Admin\Application\Contracts\Repositories\MediaFolderRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class MediaFolderService extends BaseService
{
    public function __construct(
        protected MediaFolderRepositoryInterface $repository,
    ) {}

    /** @return array<int, MediaFolderEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(MediaFolderEntity $entity): MediaFolderEntity
    {
        return $this->transaction(fn (): MediaFolderEntity => $this->repository->create($entity));
    }

    public function findBySlug(string $slug): ?MediaFolderEntity
    {
        return $this->repository->findBySlug($slug);
    }

    public function findById(int $id): MediaFolderEntity
    {
        return $this->repository->findById($id);
    }

    public function update(MediaFolderEntity $entity): MediaFolderEntity
    {
        return $this->transaction(fn (): MediaFolderEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }
}
