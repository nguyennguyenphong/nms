<?php

namespace App\Admin\Application\UseCases\TempleGallery;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Admin\Services\TempleGallery\TempleGalleryService;

class UpdateTempleGalleryUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(string $code, TempleGalleryDTO $dto): UpdateResult
    {
        return $this->service->update($code, $dto);
    }
}
