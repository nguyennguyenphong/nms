<?php

namespace App\Admin\Application\UseCases\TempleGallery;

use App\Admin\Services\TempleGallery\TempleGalleryService;

class GetTotalDraftGalleryUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getDraftGalleriesCount();
    }
}
