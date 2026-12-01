<?php

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;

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
