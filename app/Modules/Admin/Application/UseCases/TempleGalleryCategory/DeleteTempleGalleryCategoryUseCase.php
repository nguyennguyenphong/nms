<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleGalleryCategory;

use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleGalleryCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
