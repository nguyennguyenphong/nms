<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleGalleryRepositoryInterface
{
    /** @return list<TempleGalleryEntity> */
    public function getAll(bool $onlyPublished = false): array;

    public function create(TempleGalleryEntity $entity): TempleGalleryEntity;

    public function findById(int $id): TempleGalleryEntity;

    public function update(TempleGalleryEntity $entity): TempleGalleryEntity;

    public function delete(int $id): bool;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getMaxDisplayOrder(): int;

    public function getTotalGalleries(): int;

    public function getPublishedGalleriesCount(): int;

    public function getDraftGalleriesCount(): int;

    public function getFeaturedGalleriesCount(): int;

    public function getTotalDeletedData(): int;

    public function getItemsCount(int $galleryId): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, featured: int}
     */
    public function getStats(): array;

    /**
     * @return array{total: int, published: int, draft: int, featured: int, deleted: int}
     */
    public function getMetrics(): array;
}
