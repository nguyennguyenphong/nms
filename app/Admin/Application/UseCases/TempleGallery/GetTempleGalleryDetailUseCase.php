<?php

namespace App\Admin\Application\UseCases\TempleGallery;

use App\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Admin\Services\TempleGallery\TempleGalleryService;

class GetTempleGalleryDetailUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(string $code): TempleGalleryEntity
    {
        return $this->service->getByCode($code);
    }
}
