<?php

namespace App\Admin\Application\UseCases\ModelHasMedia;

use App\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;
use App\Admin\Services\ModelHasMedia\ModelHasMediaService;

class GetModelHasMediaDetailUseCase
{
    protected ModelHasMediaService $service;

    public function __construct(ModelHasMediaService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): ModelHasMediaEntity
    {
        return $this->service->findById($id);
    }
}
