<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;

/**
 * @extends BaseRepositoryInterface<TempleGalleryEntity>
 */
interface TempleGalleryRepositoryInterface extends BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, TempleGalleryEntity>
     */
    public function getAll(bool $onlyPublished = false): array;

    public function create(TempleGalleryEntity $entity): TempleGalleryEntity;

    public function findById(int $id): TempleGalleryEntity;

    public function update(TempleGalleryEntity $entity): TempleGalleryEntity;

    public function getTotalGalleries(): int;

    public function getPublishedGalleriesCount(): int;

    public function getDraftGalleriesCount(): int;

    public function getFeaturedGalleriesCount(): int;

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
