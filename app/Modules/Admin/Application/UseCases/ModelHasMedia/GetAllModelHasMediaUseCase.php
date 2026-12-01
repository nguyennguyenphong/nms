<?php

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Domain\Entities\ModelHasMedia;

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
