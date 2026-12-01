<?php

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;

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
