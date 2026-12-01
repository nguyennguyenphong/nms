<?php

namespace App\Admin\Application\UseCases\Page;

use App\Admin\Domain\Entities\Page;
use App\Admin\Services\Page\PageService;

class GetAllPageUseCase
{
    protected PageService $service;

    public function __construct(PageService $service)
    {
        $this->service = $service;
    }

    /** @return Page[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
