<?php

namespace App\Admin\Application\UseCases\ContentRevision;

use App\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;
use App\Admin\Services\ContentRevision\ContentRevisionService;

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
