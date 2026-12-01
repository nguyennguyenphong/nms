<?php

namespace App\Admin\Application\UseCases\TempleGallery;

use App\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Admin\Services\TempleGallery\TempleGalleryService;

class CreateTempleGalleryUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(TempleGalleryDTO $dto): TempleGalleryEntity
    {
        return $this->service->create($dto);
    }
}
