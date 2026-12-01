<?php

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;

class GetPageDetailUseCase
{
    protected PageService $service;

    public function __construct(PageService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): PageEntity
    {
        return $this->service->findByCode($code);
    }
}
