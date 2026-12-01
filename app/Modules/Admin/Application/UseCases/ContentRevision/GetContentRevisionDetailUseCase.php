<?php

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

class GetContentRevisionDetailUseCase
{
    protected ContentRevisionService $service;

    public function __construct(ContentRevisionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): ContentRevisionEntity
    {
        return $this->service->findById($id);
    }
}
