<?php

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleScriptureUseCase
{
    protected TempleScriptureService $service;

    public function __construct(TempleScriptureService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getService(): TempleScriptureService
    {
        return $this->service;
    }
}
