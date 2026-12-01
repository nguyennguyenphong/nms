<?php

namespace App\Admin\Application\UseCases\Taggable;

use App\Admin\Domain\Entities\Taggable;
use App\Admin\Services\Taggable\TaggableService;

class GetAllTaggableUseCase
{
    protected TaggableService $service;

    public function __construct(TaggableService $service)
    {
        $this->service = $service;
    }

    /** @return Taggable[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
