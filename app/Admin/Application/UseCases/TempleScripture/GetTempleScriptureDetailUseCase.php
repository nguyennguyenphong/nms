<?php

namespace App\Admin\Application\UseCases\TempleScripture;

use App\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Admin\Services\TempleScripture\TempleScriptureService;

class GetTempleScriptureDetailUseCase
{
    protected TempleScriptureService $service;

    public function __construct(TempleScriptureService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleScriptureEntity
    {
        return $this->service->findByCode($code);
    }
}
