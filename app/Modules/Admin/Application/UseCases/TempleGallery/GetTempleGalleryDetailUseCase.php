<?php

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;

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
