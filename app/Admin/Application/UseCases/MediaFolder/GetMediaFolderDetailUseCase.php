<?php

namespace App\Admin\Application\UseCases\MediaFolder;

use App\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use App\Admin\Services\MediaFolder\MediaFolderService;

class GetMediaFolderDetailUseCase
{
    protected MediaFolderService $service;

    public function __construct(MediaFolderService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): MediaFolderEntity
    {
        return $this->service->findByCode($code);
    }
}
