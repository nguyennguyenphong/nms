<?php

namespace App\Modules\Admin\Application\UseCases\Taggable;

use App\Modules\Admin\Application\Services\Taggable\TaggableService;
use App\Modules\Admin\Domain\Entities\Taggable;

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
