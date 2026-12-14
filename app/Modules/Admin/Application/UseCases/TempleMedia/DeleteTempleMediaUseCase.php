<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleMediaUseCase extends BaseUseCase
{
    public function __construct(protected TempleMediaService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
