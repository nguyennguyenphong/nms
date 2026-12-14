<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleInfoUseCase extends BaseUseCase
{
    public function __construct(protected TempleInfoService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
