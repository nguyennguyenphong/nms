<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;

class GetMediaFolderDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected MediaFolderService $service
    ) {}

    public function execute(int $id): MediaFolderEntity
    {
        return $this->service->findById($id);
    }
}
