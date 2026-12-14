<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleGalleryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(int $id, TempleGalleryDTO $dto): UpdateResult
    {
        return $this->service->update($id, $dto);
    }
}
