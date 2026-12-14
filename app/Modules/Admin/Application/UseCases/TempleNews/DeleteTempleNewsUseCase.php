<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleNewsUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNewsService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
