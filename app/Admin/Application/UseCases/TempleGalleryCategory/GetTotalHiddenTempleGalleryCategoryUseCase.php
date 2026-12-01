<?php

namespace App\Admin\Application\UseCases\TempleGalleryCategory;

use App\Admin\Services\TempleGalleryCategory\TempleGalleryCategoryService;

class GetTotalHiddenTempleGalleryCategoryUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getHiddenCategories();
    }
}
