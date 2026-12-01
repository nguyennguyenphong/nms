<?php

namespace App\Admin\Application\UseCases\ContentRevision;

use App\Admin\Services\ContentRevision\ContentRevisionService;

class DeleteContentRevisionUseCase
{
    protected ContentRevisionService $service;

    public function __construct(ContentRevisionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
