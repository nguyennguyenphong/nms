<?php

namespace App\Modules\Admin\Application\UseCases\TempleGalleryCategory;

use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;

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
