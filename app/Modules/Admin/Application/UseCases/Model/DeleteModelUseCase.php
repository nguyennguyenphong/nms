<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteModelUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
