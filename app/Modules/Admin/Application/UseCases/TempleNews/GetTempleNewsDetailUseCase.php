<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;

class GetTempleNewsDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNewsService $service,
    ) {}

    public function execute(int $id): TempleNewsEntity
    {
        return $this->service->findById($id);
    }
}
