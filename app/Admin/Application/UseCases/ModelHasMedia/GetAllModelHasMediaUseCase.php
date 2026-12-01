<?php

namespace App\Admin\Application\UseCases\ModelHasMedia;

use App\Admin\Domain\Entities\ModelHasMedia;
use App\Admin\Services\ModelHasMedia\ModelHasMediaService;

class GetAllModelHasMediaUseCase
{
    protected ModelHasMediaService $service;

    public function __construct(ModelHasMediaService $service)
    {
        $this->service = $service;
    }

    /** @return ModelHasMedia[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
