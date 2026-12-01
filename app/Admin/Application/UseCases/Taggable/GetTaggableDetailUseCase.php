<?php

namespace App\Admin\Application\UseCases\Taggable;

use App\Admin\Domain\Entities\Taggable as TaggableEntity;
use App\Admin\Services\Taggable\TaggableService;

class GetTaggableDetailUseCase
{
    protected TaggableService $service;

    public function __construct(TaggableService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): TaggableEntity
    {
        return $this->service->findById($id);
    }
}
