<?php

namespace App\Admin\Application\UseCases\TempleGalleryCategory;

use App\Admin\Services\TempleGalleryCategory\TempleGalleryCategoryService;

class GetAllTempleGalleryCategoryUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(bool $onlyActive = false): array
    {
        return $this->service->getAll($onlyActive);
    }

    public function getAll(bool $onlyActive = false): array
    {
        return $this->execute($onlyActive);
    }
}
