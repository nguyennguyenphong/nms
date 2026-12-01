<?php

namespace App\Admin\Application\UseCases\TempleGalleryCategory;

use App\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Admin\Services\TempleGalleryCategory\TempleGalleryCategoryService;

class GetTempleGalleryCategoryDetailUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(string $code): TempleGalleryCategoryEntity
    {
        return $this->service->findByCode($code);
    }
}
