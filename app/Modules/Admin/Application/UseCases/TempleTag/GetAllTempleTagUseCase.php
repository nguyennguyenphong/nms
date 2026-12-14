<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleTag;

class GetAllTempleTagUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleTagService $service,
    ) {}

    /**
     * @return array<int, TempleTag>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
