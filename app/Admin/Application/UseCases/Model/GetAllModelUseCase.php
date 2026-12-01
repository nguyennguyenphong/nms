<?php

namespace App\Admin\Application\UseCases\Model;

use App\Admin\Domain\Entities\Model;
use App\Admin\Services\Model\ModelService;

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
