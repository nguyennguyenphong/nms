<?php

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Domain\Entities\Model;

class GetAllModelUseCase
{
    protected ModelService $service;

    public function __construct(ModelService $service)
    {
        $this->service = $service;
    }

    /** @return Model[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
