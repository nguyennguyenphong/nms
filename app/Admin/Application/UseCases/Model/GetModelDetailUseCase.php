<?php

namespace App\Admin\Application\UseCases\Model;

use App\Admin\Domain\Entities\Model as ModelEntity;
use App\Admin\Services\Model\ModelService;

class GetModelDetailUseCase
{
    protected ModelService $service;

    public function __construct(ModelService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): ModelEntity
    {
        return $this->service->findByCode($code);
    }
}
