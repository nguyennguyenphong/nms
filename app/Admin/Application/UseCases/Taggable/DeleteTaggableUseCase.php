<?php

namespace App\Admin\Application\UseCases\Taggable;

use App\Admin\Services\Taggable\TaggableService;

class DeleteTaggableUseCase
{
    protected TaggableService $service;

    public function __construct(TaggableService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
