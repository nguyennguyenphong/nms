<?php

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;

class DeleteMediaFolderUseCase
{
    protected MediaFolderService $service;

    public function __construct(MediaFolderService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
