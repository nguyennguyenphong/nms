<?php

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Domain\Entities\ContentRevision;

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
