<?php

namespace App\Modules\Admin\Application\UseCases\Taggable;

use App\Modules\Admin\Application\Services\Taggable\TaggableService;
use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;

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
