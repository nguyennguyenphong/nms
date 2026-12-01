<?php

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;

class DeleteTempleGalleryUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
