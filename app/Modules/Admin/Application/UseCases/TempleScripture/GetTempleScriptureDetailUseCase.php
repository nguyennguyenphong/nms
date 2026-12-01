<?php

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;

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
