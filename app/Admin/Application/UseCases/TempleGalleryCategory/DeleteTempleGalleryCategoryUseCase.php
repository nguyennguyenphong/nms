<?php

namespace App\Admin\Application\UseCases\TempleGalleryCategory;

use App\Admin\Services\TempleGalleryCategory\TempleGalleryCategoryService;

class DeleteTempleGalleryCategoryUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
