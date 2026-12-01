<?php

namespace App\Admin\Application\UseCases\Page;

use App\Admin\Services\Page\PageService;

class DeletePageUseCase
{
    protected PageService $service;

    public function __construct(PageService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
