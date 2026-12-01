<?php

namespace App\Admin\Application\UseCases\TempleGalleryCategory;

use App\Admin\Services\TempleGalleryCategory\TempleGalleryCategoryService;

class GetActiveTempleGalleryCategoryUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(): array
    {
        return $this->service->getActive();
    }
}
