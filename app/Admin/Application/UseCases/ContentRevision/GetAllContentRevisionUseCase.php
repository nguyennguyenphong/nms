<?php

namespace App\Admin\Application\UseCases\ContentRevision;

use App\Admin\Domain\Entities\ContentRevision;
use App\Admin\Services\ContentRevision\ContentRevisionService;

class GetAllContentRevisionUseCase
{
    protected ContentRevisionService $service;

    public function __construct(ContentRevisionService $service)
    {
        $this->service = $service;
    }

    /** @return ContentRevision[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
