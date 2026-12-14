<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteMediaFolderUseCase extends BaseUseCase
{
    public function __construct(
        protected MediaFolderService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
