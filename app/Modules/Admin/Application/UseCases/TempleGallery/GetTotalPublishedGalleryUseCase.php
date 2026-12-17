<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryStatsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalPublishedGalleryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleGalleryStatsService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getPublishedGalleriesCount();
    }
}
