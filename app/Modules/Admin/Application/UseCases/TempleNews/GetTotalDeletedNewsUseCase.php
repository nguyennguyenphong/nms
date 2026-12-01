<?php

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;

class GetTotalDeletedNewsUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedNews();
    }
}
