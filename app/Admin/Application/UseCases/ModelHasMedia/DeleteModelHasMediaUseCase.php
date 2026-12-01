<?php

namespace App\Admin\Application\UseCases\ModelHasMedia;

use App\Admin\Services\ModelHasMedia\ModelHasMediaService;

class DeleteModelHasMediaUseCase
{
    protected ModelHasMediaService $service;

    public function __construct(ModelHasMediaService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
