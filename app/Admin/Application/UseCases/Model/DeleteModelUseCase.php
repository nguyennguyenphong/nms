<?php

namespace App\Admin\Application\UseCases\Model;

use App\Admin\Services\Model\ModelService;

class DeleteModelUseCase
{
    protected ModelService $service;

    public function __construct(ModelService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
