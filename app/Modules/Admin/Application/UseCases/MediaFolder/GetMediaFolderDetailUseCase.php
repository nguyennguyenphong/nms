<?php

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;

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
