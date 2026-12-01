<?php

namespace App\Modules\Admin\Application\UseCases\TempleGallery;

use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleGalleryUseCase
{
    public function __construct(
        protected TempleGalleryService $service
    ) {}

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getAll(bool $onlyPublished = false): array
    {
        return $this->service->getAll($onlyPublished);
    }
}
