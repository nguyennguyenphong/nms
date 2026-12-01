<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleGalleryRepositoryInterface
{
    public function getAll(bool $onlyPublished = false): array;

    public function create(TempleGalleryEntity $entity): TempleGalleryEntity;

    public function findByCode(string $code): TempleGalleryEntity;

    public function update(TempleGalleryEntity $entity): TempleGalleryEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getMaxDisplayOrder(): int;

    public function getTotalGalleries(): int;

    public function getPublishedGalleriesCount(): int;

    public function getDraftGalleriesCount(): int;

    public function getFeaturedGalleriesCount(): int;

    public function getTotalDeletedData(): int;

    public function getItemsCount(int $galleryId): int;
}
