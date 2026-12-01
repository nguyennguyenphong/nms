<?php

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllMediaFolderUseCase
{
    protected MediaFolderService $service;

    public function __construct(MediaFolderService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
