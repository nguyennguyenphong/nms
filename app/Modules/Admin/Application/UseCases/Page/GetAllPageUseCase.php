<?php

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Domain\Entities\Page;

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
