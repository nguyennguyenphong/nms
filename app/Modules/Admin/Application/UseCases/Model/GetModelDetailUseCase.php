<?php

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;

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
