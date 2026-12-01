<?php

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;

class DeleteModelUseCase
{
    protected ModelService $service;

    public function __construct(ModelService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
