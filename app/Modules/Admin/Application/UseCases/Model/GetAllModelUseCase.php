<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Model;

class GetAllModelUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelService $service
    ) {}

    /**
     * @return array<int, Model>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
