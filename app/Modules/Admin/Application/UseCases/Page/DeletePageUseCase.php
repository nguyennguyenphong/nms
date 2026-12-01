<?php

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;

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
