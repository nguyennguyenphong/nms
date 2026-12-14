<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleTagUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleTagService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
