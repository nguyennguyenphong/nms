<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleGalleryCategory;

use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;

class GetAllTempleGalleryCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    /**
     * @return array<int, TempleGalleryCategoryEntity>
     */
    public function execute(bool $onlyActive = false): array
    {
        return $this->service->getAll($onlyActive);
    }

    /**
     * @return array<int, TempleGalleryCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array
    {
        return $this->execute($onlyActive);
    }
}
