<?php

namespace App\Admin\Application\UseCases\Page;

use App\Admin\Domain\Entities\Page as PageEntity;
use App\Admin\Services\Page\PageService;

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
