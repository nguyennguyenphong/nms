<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleGalleryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
