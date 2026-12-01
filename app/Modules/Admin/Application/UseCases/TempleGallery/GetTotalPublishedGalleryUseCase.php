<?php

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;

class GetTotalPublishedGalleryUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getPublishedGalleriesCount();
    }
}
