<?php

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;

class DeleteTempleScriptureUseCase
{
    protected TempleScriptureService $service;

    public function __construct(TempleScriptureService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
