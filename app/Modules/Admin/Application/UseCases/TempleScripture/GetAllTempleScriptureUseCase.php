<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleScriptureUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleScriptureService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getService(): TempleScriptureService
    {
        return $this->service;
    }
}
