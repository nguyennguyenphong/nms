<?php

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;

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
